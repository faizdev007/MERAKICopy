<?php

namespace App\Http\Controllers;

use App\Mail\BookingRequestMail;
use App\Mail\ContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class ContactController extends Controller
{
    /**
     * Handle contact form submission
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Store form data in session for thank you page
        Session::put('form_data', [
            'type' => 'contact',
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        return redirect()->route('thank-you');
    }

    /**
     * Handle booking form submission
     */
    public function submitBooking(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'service' => 'required|string|max:255',
            'date' => 'required|date',
            'message' => 'nullable|string',
        ]);

        // Store form data in session for thank you page
        Session::put('form_data', [
            'type' => 'booking',
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'service' => $validated['service'],
            'date' => $validated['date'],
            'message' => $validated['message'] ?? null,
        ]);

        return redirect()->route('thank-you');
    }

    /**
     * Show thank you page and send email
     */
    public function thankYou()
    {
        $formData = Session::get('form_data');

        // Send email if form data exists
        if ($formData) {
            try {
                // Get recipient email from config
                $recipientEmail = config('mail.to.address');
                $recipientName = config('mail.to.name');

                if ($formData['type'] === 'booking') {
                    // Send booking request email to studio
                    Mail::to($recipientEmail, $recipientName)->send(
                        new BookingRequestMail($formData)
                    );
                    
                    // Send confirmation email to customer
                    Mail::to($formData['email'])->send(
                        new BookingRequestMail($formData, true)
                    );
                } elseif ($formData['type'] === 'contact') {
                    // Send contact form email to studio
                    Mail::to($recipientEmail, $recipientName)->send(
                        new ContactFormMail($formData)
                    );
                    
                    // Send confirmation email to customer
                    Mail::to($formData['email'])->send(
                        new ContactFormMail($formData, true)
                    );
                }
            } catch (\Exception $e) {
                // Log error but don't prevent page from showing
                \Log::error('Email sending failed: ' . $e->getMessage());
            }

            // Clear session data after sending email
            Session::forget('form_data');
        }

        return view('thankyou');
    }
}
