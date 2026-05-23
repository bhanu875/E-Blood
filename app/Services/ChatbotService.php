<?php

namespace App\Services;

class ChatbotService
{
    /**
     * Rule-based chatbot for blood donation FAQs.
     */
    public function getResponse(string $message): string
    {
        $message = strtolower(trim($message));

        $rules = [
            // Eligibility questions
            ['patterns' => ['eligible', 'can i donate', 'who can donate'],
             'response' => 'Generally, healthy adults aged 18-65 who weigh at least 50kg can donate blood. Males must wait 90 days between donations, females 120 days. You should not have any active infections or chronic diseases.'],

            // Blood types
            ['patterns' => ['blood type', 'blood group', 'compatible'],
             'response' => 'There are 8 main blood types: A+, A-, B+, B-, AB+, AB-, O+, O-. O- is the universal donor (can give to anyone). AB+ is the universal receiver. For your specific compatibility, please check our smart matching system.'],

            // Donation process
            ['patterns' => ['how to donate', 'donation process', 'steps to donate'],
             'response' => '1. Register as a donor on our platform. 2. Complete your health profile. 3. Search for a nearby hospital or respond to a request. 4. Book an appointment. 5. Visit the hospital at your scheduled time. The donation takes about 10-15 minutes!'],

            // Emergency
            ['patterns' => ['emergency', 'urgent', 'critical'],
             'response' => 'For emergency blood requests, use our Emergency Request feature. It immediately notifies all eligible donors within your area. You can set urgency level to "critical" for maximum priority.'],

            // Side effects
            ['patterns' => ['side effect', 'risk', 'danger', 'safe'],
             'response' => 'Blood donation is very safe. You might feel slightly lightheaded or have mild bruising at the needle site. Drink plenty of water and rest for a few hours after donating. Your body replaces the donated blood within 24-48 hours.'],

            // Cooldown
            ['patterns' => ['how often', 'wait', 'cooldown', 'frequency'],
             'response' => 'Males can donate every 90 days (about 3 months). Females can donate every 120 days (about 4 months). Our system automatically tracks this for you.'],

            // Appointment
            ['patterns' => ['appointment', 'book', 'schedule'],
             'response' => 'You can book an appointment by going to the Appointments section, selecting a hospital, and choosing an available time slot. You\'ll receive a confirmation notification.'],

            // Greeting
            ['patterns' => ['hello', 'hi', 'hey', 'help'],
             'response' => 'Hello! I\'m the e-Blood assistant. I can help you with questions about blood donation, eligibility, finding donors, emergency requests, and more. What would you like to know?'],

            // Thank you
            ['patterns' => ['thank', 'thanks'],
             'response' => 'You\'re welcome! Remember, every blood donation can save up to 3 lives. If you have any more questions, feel free to ask!'],
        ];

        foreach ($rules as $rule) {
            foreach ($rule['patterns'] as $pattern) {
                if (str_contains($message, $pattern)) {
                    return $rule['response'];
                }
            }
        }

        return 'I\'m not sure about that. You can ask me about blood donation eligibility, the donation process, blood types, emergency requests, or booking appointments. For specific help, please contact our support team.';
    }
}
