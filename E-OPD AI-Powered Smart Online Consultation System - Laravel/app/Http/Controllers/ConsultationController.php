<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prescription;
use App\Models\Content;
class ConsultationController extends Controller
{
    public function index()
    {
        return view('consultation');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'age' => 'required|integer|min:0|max:150',
            'gender' => 'required|in:Male,Female,Other',
            'bp' => 'nullable|string|max:20',
            'sugar' => 'nullable|string|max:20',
            'symptoms' => 'required|string|min:10',
        ]);



        // Fetch hospital and doctor info from Content model
        $content = Content::first();

        $prompt = "Act as Allopathy Doctor and Generate a professional and neatly formatted medical prescription in HTML using Bootstrap 5 for the following patient and doctor details:\n";
        $prompt .= "Hospital Name: {$content->hospital_name}\n";
        $prompt .= "Doctor Name: {$content->doctor_name}\n";
        $prompt .= "Doctor Registration No: {$content->doctor_registration_no}\n";
        $prompt .= "Doctor Qualification: {$content->doctor_qualification}\n";
        $prompt .= "Doctor Contact: {$content->doctor_contact}\n\n";

        $prompt .= "Patient Name: {$validated['name']}\n";
        $prompt .= "Age: {$validated['age']}\n";
        $prompt .= "Gender: {$validated['gender']}\n";
        $prompt .= "Blood Pressure: " . ($validated['bp'] ?? 'N/A') . "\n";
        $prompt .= "Sugar Level: " . ($validated['sugar'] ?? 'N/A') . "\n";
        $prompt .= "Symptoms: '{$validated['symptoms']}'\n\n";

        $prompt .= "The output should be a structured HTML formatted using Bootstrap 5 inside a container, but do NOT include the <html> or <body> tags. Output should start directly with HTML elements like <div> or <section>. Do not use triple backticks or markdown formatting in the response.";

        // Call Gemini Flash API using native cURL
        $apiKey = env('GEMINI_API_KEY');
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';

        $payload = json_encode([
            'contents' => [[
                'parts' => [[ 'text' => $prompt ]]
            ]]
        ]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'x-goog-api-key: ' . $apiKey
        ]);

        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $result) {
            $data = json_decode($result, true);
           
            $htmlContent = $data['candidates'][0]['content']['parts'][0]['text'] ?? '<div class="alert alert-danger">No response from AI.</div>';
            $htmlContent = preg_replace('/^```html|```$/m', '', trim($htmlContent));
        } else {
            $htmlContent = '<div class="alert alert-danger">Failed to get response from Gemini API.</div>';
        }


        // Store the prescription in the database
        $prescription = new Prescription();
        $prescription->name = $validated['name'];
        $prescription->age = $validated['age'];
        $prescription->gender = $validated['gender'];
        $prescription->bp = $validated['bp'] ?? null;
        $prescription->sugar = $validated['sugar'] ?? null;
        $prescription->symptoms = $validated['symptoms'];
        $prescription->response = $htmlContent;
        $prescription->save();

        return redirect()->route('consultation')->with('htmlContent', $htmlContent);
    }
}