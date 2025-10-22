<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Question;
use App\Models\Option;

class ImportChapterQuestions extends Command
{
    protected $signature = 'import:chapter-questions';
    protected $description = 'Import chapter questions and options from CSV';

    public function handle()
    {
        $path = storage_path('app/full_chapters_english.csv');

        if (!file_exists($path)) {
            $this->error("CSV file not found at: $path");
            return;
        }

        $file = fopen($path, 'r');
        $header = fgetcsv($file); // Read the header row

        while (($row = fgetcsv($file)) !== false) {

            $data = array_combine($header, $row);
            dump($data );
            $question = Question::find($data['Question ID']);

            if (!$question) {
                $question = Question::create([
                    'id'             => $data['Question ID'],
                    'book_id'        => $data['Book ID'],
                    'chapter_id'     => $data['Chapter ID'],
                    'question'       => $data['Question Text'],
                    'question_type'  => $data['Question Type'],
                    'correct_answer' => $data['Correct Answer'],
                ]);
            } else {
                $question->update([
                    'book_id'        => $data['Book ID'],
                    'chapter_id'     => $data['Chapter ID'],
                    'question'       => $data['Question Text'],
                    'question_type'  => $data['Question Type'],
                    'correct_answer' => $data['Correct Answer'],
                ]);
            }

            // ✅ For MCQs: recreate options
            if (strtolower($data['Question Type']) === 'mcq') {
                $question->options()->delete();

                foreach (['A', 'B', 'C', 'D'] as $key) {
                    $optionText = $data["Option $key"] ?? null;

                    if (!empty(trim($optionText))) {
                        Option::create([
                            'question_id' => $question->id,
                            'option_key'  => $key,
                            'option_text' => $optionText,
                        ]);
                    }
                }
            }
        }

        fclose($file);

        $this->info("✅ Questions and options imported/updated successfully.");
    }


}
