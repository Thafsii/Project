<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ExamQuestion;

class ExamQuestionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
    {
        $questions = [
            [
                'question' => 'What does PHP stand for?',
                'options' => json_encode(['Personal Home Page', 'Private Home Page', 'Preprocessor Hypertext', 'None']),
                'correct_answer' => 'Personal Home Page',
            ],
            [
                'question' => 'Laravel is a ____?',
                'options' => json_encode(['Framework', 'Database', 'Server', 'Language']),
                'correct_answer' => 'Framework',
            ],
            [
                'question' => 'Which database is commonly used with Laravel?',
                'options' => json_encode(['MongoDB', 'MySQL', 'SQLite', 'Oracle']),
                'correct_answer' => 'MySQL',
            ],
            [
                'question' => 'What is MVC?',
                'options' => json_encode(['Model View Controller', 'Main View Control', 'Model Version Control', 'None']),
                'correct_answer' => 'Model View Controller',
            ],
            [
                'question' => 'Which command creates a controller?',
                'options' => json_encode(['make:controller', 'create:controller', 'php controller', 'artisan:new']),
                'correct_answer' => 'make:controller',
            ],
            [
                'question' => 'Blade is Laravel’s ____?',
                'options' => json_encode(['Template Engine', 'Database', 'API', 'Compiler']),
                'correct_answer' => 'Template Engine',
            ],
            [
                'question' => 'Which file defines routes?',
                'options' => json_encode(['routes/web.php', 'index.php', 'config.php', 'app.php']),
                'correct_answer' => 'routes/web.php',
            ],
            [
                'question' => 'What is Artisan?',
                'options' => json_encode(['CLI tool', 'Database', 'Framework', 'IDE']),
                'correct_answer' => 'CLI tool',
            ],
            [
                'question' => 'Which HTTP method submits data?',
                'options' => json_encode(['GET', 'POST', 'PUT', 'DELETE']),
                'correct_answer' => 'POST',
            ],
            [
                'question' => 'Which ORM does Laravel use?',
                'options' => json_encode(['Eloquent', 'Hibernate', 'Doctrine', 'ActiveRecord']),
                'correct_answer' => 'Eloquent',
            ],
            [
                'question' => 'PHP is a ____ language?',
                'options' => json_encode(['Server-side', 'Client-side', 'Markup', 'Styling']),
                'correct_answer' => 'Server-side',
            ],
            [
                'question' => 'What does SQL stand for?',
                'options' => json_encode(['Structured Query Language', 'Simple Query Language', 'Server Query Language', 'None']),
                'correct_answer' => 'Structured Query Language',
            ],
            [
                'question' => 'Laravel uses which pattern?',
                'options' => json_encode(['MVC', 'MVVM', 'MVP', 'None']),
                'correct_answer' => 'MVC',
            ],
            [
                'question' => 'Which command runs migrations?',
                'options' => json_encode(['migrate', 'run:migrate', 'artisan migrate', 'db:migrate']),
                'correct_answer' => 'artisan migrate',
            ],
            [
                'question' => 'CSRF stands for?',
                'options' => json_encode(['Cross Site Request Forgery', 'Cross Server Request Form', 'None', 'Cross Script Request']),
                'correct_answer' => 'Cross Site Request Forgery',
            ],
            [
                'question' => 'Which file stores env variables?',
                'options' => json_encode(['.env', 'config.php', 'env.php', 'settings.php']),
                'correct_answer' => '.env',
            ],
            [
                'question' => 'Which tag includes CSS in HTML?',
                'options' => json_encode(['<link>', '<style>', '<css>', '<script>']),
                'correct_answer' => '<link>',
            ],
            [
                'question' => 'HTML stands for?',
                'options' => json_encode(['HyperText Markup Language', 'HighText Language', 'Hyper Transfer Language', 'None']),
                'correct_answer' => 'HyperText Markup Language',
            ],
            [
                'question' => 'Which is a JS framework?',
                'options' => json_encode(['React', 'Laravel', 'PHP', 'MySQL']),
                'correct_answer' => 'React',
            ],
            [
                'question' => 'Which is NOT a database?',
                'options' => json_encode(['MySQL', 'MongoDB', 'Oracle', 'Laravel']),
                'correct_answer' => 'Laravel',
            ],
        ];

        foreach ($questions as $q) {
            ExamQuestion::create($q);
        }
    }
}
