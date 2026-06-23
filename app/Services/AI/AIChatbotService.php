<?php

namespace App\Services\AI;

use App\Models\User;
use App\Models\Subject;
use App\Models\Exam;
use App\Models\Goal;
use App\Models\TimetableSlot;
use App\Models\ChatMessage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AIChatbotService
{
    protected AIProvider $ai;

    public function __construct()
    {
        $this->ai = new AIProvider();
    }

    /**
     * Get a chat response from the AI assistant.
     *
     * @param User $user
     * @param string $message The latest user message
     * @param array $history Previous messages as array of arrays [['role' => 'user|assistant', 'message' => '...']]
     * @return string
     */
    public function chat(User $user, string $message, array $history = []): string
    {
        // 1. Gather student context
        $subjects = $user->subjects()->get()->pluck('name')->toArray();
        $exams = $user->exams()->with('subject')->get()->map(function ($ex) {
            return "{$ex->name} for {$ex->subject->name} on {$ex->exam_date->toDateString()} at {$ex->exam_time} (Venue: {$ex->venue})";
        })->toArray();
        
        $todaySlots = $user->timetableSlots()
            ->whereDate('date', Carbon::today())
            ->with('subject')
            ->orderBy('start_time')
            ->get()
            ->map(function ($slot) {
                $subName = $slot->subject ? $slot->subject->name : 'Rest Break';
                return "[{$slot->start_time->format('H:i')} - {$slot->end_time->format('H:i')}] {$slot->title} ({$subName})";
            })->toArray();

        $goals = $user->goals()->where('status', 'active')->pluck('title')->toArray();

        $contextString = sprintf(
            "User Name: %s\nXP Points: %d\nStreaks: %d days\nEnrolled Subjects: %s\nUpcoming Exams: %s\nToday's Timetable: %s\nActive Goals: %s",
            $user->name,
            $user->xp,
            $user->streak_days,
            implode(', ', $subjects),
            implode('; ', $exams),
            implode('; ', $todaySlots),
            implode(', ', $goals)
        );

        $systemPrompt = "You are a personal academic study assistant. "
            . "Your job is to help the user manage their time, study efficiently, and prepare for exams. "
            . "Speak professionally, maintain encouraging tones, and always utilize the user's specific context provided below. "
            . "Give concise, action-oriented advice (under 150 words).\n\n"
            . "Student Context:\n" . $contextString;

        try {
            $this->ai->setUserId($user->id);

            // Package the conversation history for the model
            $messagesFormatted = "";
            foreach ($history as $chat) {
                $role = strtoupper($chat['role'] ?? 'user');
                $msg = $chat['message'] ?? '';
                $messagesFormatted .= "{$role}: {$msg}\n";
            }
            $messagesFormatted .= "USER: {$message}";

            $response = $this->ai->query($systemPrompt, $messagesFormatted, false);
            return $response;

        } catch (\Exception $e) {
            Log::warning("AI Chatbot query failed: {$e->getMessage()}. Invoking local pattern matcher fallback.");
            return $this->localChatbotResponse($user, $message, $subjects, $exams, $todaySlots, $goals);
        }
    }

    /**
     * Smart, highly conversational offline pattern matcher for study guidance.
     */
    protected function localChatbotResponse(User $user, string $message, array $subjects, array $exams, array $todaySlots, array $goals): string
    {
        $msgLower = strtolower($message);
        $subjectsList = !empty($subjects) ? implode(', ', $subjects) : 'your courses';
        $goalsList = !empty($goals) ? implode(', ', $goals) : 'your current targets';
        
        $apiTip = "\n\n💡 *Tip: Add an `OPENAI_API_KEY` or `GEMINI_API_KEY` to your `.env` file to unlock full generative AI study conversations!*";

        // 1. Greetings & Introductions
        if (preg_match('/\b(hi|hello|hey|greetings|sup|yo|hola|morning|afternoon)\b/', $msgLower)) {
            $greetings = [
                "Hello {$user->name}! 🌟 Your AI study partner is here. I see you are enrolled in {$subjectsList}. What subject are we mastering today? Type 'exams', 'today's timetable', or ask for some 'study tips'!",
                "Hey there, {$user->name}! Ready for a productive study sprint? We have a streak of {$user->streak_days} days going strong! What are we working on? 📚",
                "Hi {$user->name}! Great to see you in the study lab. Let's make progress on your goals today: [{$goalsList}]. How can I help you organize your session?"
            ];
            return $greetings[array_rand($greetings)] . $apiTip;
        }

        // 2. Exam Preparations & Timetables (Handles space in 'time table')
        if (str_contains($msgLower, 'exam') || str_contains($msgLower, 'test') || str_contains($msgLower, 'quiz')) {
            if (empty($exams)) {
                return "Hi {$user->name}! You don't have any exams scheduled in your study calendar right now. This is the perfect window to focus on steady, stress-free review of {$subjectsList}!" . $apiTip;
            }
            return "Hi {$user->name}! Scanning your academic calendar, I found these upcoming exams:\n• " 
                . implode("\n• ", $exams) 
                . "\n\n*Study Partner Recommendation:* Schedule a 90-minute daily slot for your closest exam. Make sure to distribute topics evenly!" . $apiTip;
        }

        // 2b. Suggest / Recommend study timetable structure
        if ((str_contains($msgLower, 'suggest') || str_contains($msgLower, 'recommend') || str_contains($msgLower, 'create') || str_contains($msgLower, 'make') || str_contains($msgLower, 'structure') || str_contains($msgLower, 'give me')) 
            && (str_contains($msgLower, 'timetable') || str_contains($msgLower, 'time table') || str_contains($msgLower, 'schedule') || str_contains($msgLower, 'study plan'))) {
            
            return "Hi {$user->name}! 📅 I would love to suggest an optimized study timetable template for you. Based on your enrolled courses (**{$subjectsList}**), here is a premium balanced study schedule suggestion:\n\n"
                . "🌅 **Morning Session (Focus & Core):**\n"
                . "• **09:00 AM - 10:30 AM:** Hardest subject practice (e.g. Mathematics review). Dedicate this slot to deep conceptual practice while your brain is fresh.\n\n"
                . "🌤️ **Mid-Day Session (Application & Tasks):**\n"
                . "• **11:00 AM - 12:30 PM:** Coding or technical tasks (e.g. Computer Science practice). Complete small, focused micro-tasks.\n\n"
                . "🌆 **Evening Session (Active Recall & Review):**\n"
                . "• **04:00 PM - 05:30 PM:** Mixed quick-fire review of all subjects (e.g. Physics core terms) using flashcards or spaced repetition.\n\n"
                . "⏱️ *Study Partner Tip:* Use the **Pomodoro Timer** (25 min study, 5 min break) for each block to maintain high focus. You can also click **'Generate AI Timetable'** in your sidebar to synthesize and save a dynamic plan directly to your calendar!" . $apiTip;
        }

        if (str_contains($msgLower, 'timetable') || str_contains($msgLower, 'time table') || str_contains($msgLower, 'schedule') || str_contains($msgLower, 'today') || str_contains($msgLower, 'study plan')) {
            if (empty($todaySlots)) {
                return "Hi {$user->name}! I don't see any active slots scheduled for today. You can click 'Generate AI Timetable' in the sidebar to let our algorithm construct an optimized weekly plan for {$subjectsList}!" . $apiTip;
            }
            return "Here is your study calendar for today:\n• " 
                . implode("\n• ", $todaySlots) 
                . "\n\nRemember to mark slots as completed on your dashboard to claim a **+10 XP** boost! ⚡" . $apiTip;
        }

        // 3. Goals & Motivation
        if (str_contains($msgLower, 'goal') || str_contains($msgLower, 'target') || str_contains($msgLower, 'achieve')) {
            if (empty($goals)) {
                return "You have no active targets set right now. Setting a weekly goal keeps your motivation high! What are we working towards?" . $apiTip;
            }
            return "You are currently chasing these active goals:\n• " 
                . implode("\n• ", $goals) 
                . "\n\nCompleting a goal awards a massive **+50 XP** bonus to your profile! You're doing great." . $apiTip;
        }

        // 4. Study Stress, Burnout, Laziness or Fatigue
        if (preg_match('/\b(tired|bored|lazy|hard|anxious|stress|sad|fail|give up|sleepy|exhausted|burnout)\b/', $msgLower)) {
            return "I hear you, {$user->name}. 🧡 Studying can feel overwhelming, and it's completely normal to feel fatigued. "
                . "But look at what you've done: you have **{$user->xp} XP** points and a **{$user->streak_days}-day study streak**! "
                . "Instead of pushing hard, let's do a micro-session. Open the **Pomodoro Timer** in the sidebar and commit to just 10 minutes of low-pressure reading. You've got this!" . $apiTip;
        }

        // 5. Scientific Study Tips & Techniques
        if (preg_match('/\b(tips|how to study|technique|method|focus|distract|optimize|study tips)\b/', $msgLower)) {
            return "To maximize your study productivity for {$subjectsList}, I highly recommend these two scientific methods:\n\n"
                . "1. 🧠 **Active Recall:** Close your textbooks and write down or speak everything you remember from scratch. Testing yourself builds much stronger memory retention than re-reading.\n"
                . "2. 🔄 **Spaced Repetition:** Revisit your topics at expanding intervals (1 day, 3 days, 7 days). This breaks the forgetting curve and commits facts to long-term memory!\n\n"
                . "Try scheduling small daily review slots for these methods using your Smart Timetable Generator timetable!" . $apiTip;
        }

        // 6. Pomodoro / Timers
        if (preg_match('/\b(pomodoro|timer|clock|stopwatch|countdown)\b/', $msgLower) || str_contains($msgLower, 'time block')) {
            return "The **Pomodoro Timer** is located in your Smart Timetable Generator sidebar. It alternates 25 minutes of high-intensity focus with a 5-minute break. This scientific routine prevents mental fatigue, builds momentum, and maximizes productivity score!" . $apiTip;
        }

        // 7. Enrolled Subject-Specific Tips (with smart abbreviation recognition)
        foreach ($subjects as $subject) {
            $subLower = strtolower($subject);
            $aliases = [$subLower];
            
            if (str_contains($subLower, 'computer science') || str_contains($subLower, 'computer')) {
                $aliases[] = 'cs';
                $aliases[] = 'cse';
                $aliases[] = 'coding';
                $aliases[] = 'programming';
            }
            if (str_contains($subLower, 'mathematics') || str_contains($subLower, 'math')) {
                $aliases[] = 'math';
                $aliases[] = 'maths';
                $aliases[] = 'algebra';
                $aliases[] = 'calculus';
            }
            if (str_contains($subLower, 'physics')) {
                $aliases[] = 'phy';
            }

            foreach ($aliases as $alias) {
                if (preg_match('/\b' . preg_quote($alias, '/') . '\b/', $msgLower) || str_contains($msgLower, $alias)) {
                    return "I see you're asking about **{$subject}**! 📚 Here is a targeted study tip for {$subject}:\n"
                        . "• Focus on breaking down the core concepts into simple, byte-sized modules.\n"
                        . "• Set up a 25-minute Pomodoro study block specifically for {$subject} practice questions.\n"
                        . "• Write down any difficult terms in your notes and schedule an active review slot tomorrow to test yourself." . $apiTip;
                }
            }
        }

        // 8. General Questions (Offline Explanation Helper)
        if (preg_match('/\b(what is|explain|how do|define|help me with|tutor)\b/', $msgLower)) {
            return "I would love to tutor you on that! Currently, our generative AI engine is in **Smart Offline Mode** because the API key is not yet configured in our `.env` file.\n\n"
                . "To study this topic effectively right now, I suggest: \n"
                . "1. Outline the main definition in 2 simple sentences.\n"
                . "2. Solve or write down one basic practical example.\n"
                . "3. Attempt to explain it out loud as if you were teaching a beginner.\n\n"
                . "Once an API key is added, I'll be able to explain, define, and tutor you on any complex topic interactively!" . $apiTip;
        }

        // 9. Default fallback conversational prompter
        return "Hi {$user->name}! I am your AI Study Partner. While my generative engine is in **Smart Offline Mode**, I can still help you manage your timetable!\n\n"
            . "Ask me about your **'exams'**, **'today's timetable'**, **'goals'**, **'study tips'**, or tell me if you're feeling **'tired'** and want a quick motivation boost!" . $apiTip;
    }
}
