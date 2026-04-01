<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    /**
     * Display the contact page
     */
    public function index()
    {
        return view('contact');
    }

    /**
     * Handle contact form submission
     */
    public function send(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:2000',
        ], [
            'name.required' => 'Please enter your name',
            'email.required' => 'Please enter your email address',
            'email.email' => 'Please enter a valid email address',
            'subject.required' => 'Please select a subject',
            'message.required' => 'Please enter your message',
            'message.min' => 'Message must be at least 10 characters',
        ]);

        try {
            // Store the contact message in the database (optional)
            // You can create a ContactMessage model and migration if needed
            
            // Log the contact form submission
            Log::info('Contact Form Submission', [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? 'N/A',
                'subject' => $validated['subject'],
                'message' => $validated['message'],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'timestamp' => now(),
            ]);

            // Send email notification to admin
            Mail::send('emails.contact', ['data' => $validated], function ($message) use ($validated) {
                $message->to('kellyashley214@gmail.com')
                    ->subject('New Contact Form Submission: ' . $validated['subject'])
                    ->replyTo($validated['email'], $validated['name']);
            });

            // Send confirmation email to user
            Mail::send('emails.contact-confirmation', ['data' => $validated], function ($message) use ($validated) {
                $message->to($validated['email'])
                    ->subject('Thank you for contacting MyShop');
            });

            return redirect()->route('contact')->with('success', 
                'Thank you for contacting us! We have received your message and will get back to you within 24 hours.');
        } catch (\Exception $e) {
            Log::error('Contact Form Error: ' . $e->getMessage());
            
            return redirect()->route('contact')->with('error', 
                'Sorry, there was an error sending your message. Please try again or call us directly at 0265 282 847.');
        }
    }
}
