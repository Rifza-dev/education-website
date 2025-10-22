<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Chapter;

class BookChapterSeeder extends Seeder
{
    public function run()
    {
        $books = [
            [
                'id' => 1,
                'name' => 'Physics',
                'icon' => 'fa-solid fa-atom',
                'class_id' => 1,
                'chapters' => [
                    'Kinematics', 'Dynamics', 'Work and Energy', 'Waves',
                    'Physical Quantities and Measurement', 'Turning Effect of Forces',
                    'Reflection of Light', 'Thermal Properties of Matter', 'Transfer of Heat',
                ]
            ],
            [
                'id' => 2,
                'name' => 'Chemistry',
                'icon' => 'fa-solid fa-flask',
                'class_id' => 1,
                'chapters' => [
                    'Fundamentals of Chemistry', 'Structure of Atom', 'Periodic Table and Periodicity of Properties',
                    'Structure of Molecules', 'Physical States of Matter', 'Solutions', 'Electrochemistry', 'Chemical Reactivity',
                ]
            ],
            [
                'id' => 3,
                'name' => 'Biology',
                'icon' => 'fa-solid fa-dna',
                'class_id' => 1,
                'chapters' => [
                    'Introduction to Biology', 'Solving a Biological Problem', 'Biodiversity', 'Cells and Tissues',
                    'Cell Cycle', 'Enzymes', 'Bioenergetics', 'Nutrition', 'Transport',
                ]
            ],
            [
                'id' => 4,
                'name' => 'Mathematics',
                'icon' => 'fa-solid fa-square-root-alt',
                'class_id' => 1,
                'chapters' => [
                    'Sets', 'Real and Complex Numbers', 'Logarithms', 'Algebraic Expressions and Formulas', 'Factorization',
                    'Algebraic Manipulation', 'Linear Equations', 'Linear Inequalities', 'Coordinate Geometry',
                    'Introduction to Geometry', 'Lines and Angles', 'Triangles', 'Parallelograms and Triangles',
                    'Circles', 'Geometry of Solids',
                ]
            ],
            [
                'id' => 5,
                'name' => 'Computer Science',
                'icon' => 'fa-solid fa-laptop-code',
                'class_id' => 1,
                'chapters' => [
                    'Introduction to Computer', 'Components of a Computer', 'Input and Output Devices', 'Storage Devices',
                    'Data Representation', 'Computer Software', 'Introduction to Windows', 'Word Processing', 'Introduction to Internet',
                ]
            ],
            [
                'id' => 6,
                'name' => 'English',
                'icon' => 'fa-solid fa-book-open',
                'class_id' => 1,
                'chapters' => [
                    'The Saviour of Mankind', 'Patriotism', 'Media and Its Impact', 'Hazrat Asma (RA)', 'Daffodils',
                    'Quaid’s Vision and Pakistan', 'Sultan Ahmad Mosque', 'Stopping by Woods on a Snowy Evening',
                    'All is Not Lost', 'Drug Addiction', 'Noise in the Environment', 'Three Days to See', 'Grammar and Composition',
                ]
            ],
            [
                'id' => 7,
                'name' => 'Urdu',
                'icon' => 'fa-solid fa-pen-nib',
                'class_id' => 1,
                'chapters' => [
                    'Hamd', 'Naat', 'Sab Se Khoobsurat Nazara', 'Baba Sahba', 'Nasihat', 'Mazhab Aur Science',
                    'Musalman Ka Ilmi Muqam', 'Pakistani Qaumiyat', 'Mirza Ghalib', 'Ustad Mohtaram',
                    'Iqbal Ka Paigham', 'Kamyabi Ka Raaz',
                ]
            ],
            [
                'id' => 8,
                'name' => 'Islamiyat',
                'icon' => 'fa-solid fa-mosque',
                'class_id' => 1,
                'chapters' => [
                    'Tauheed', 'Risalat', 'Akhirat', 'Quran Pak Ki Fazilat', 'Huqooq-ul-Ibad',
                    'Namaz', 'Roza', 'Zakat', 'Hajj', 'Islami Taleemaat Aur Jadeed Science',
                ]
            ],
        ];

        $chapterId = 1;

        foreach ($books as $bookData) {
            $book = Book::create([
                'id' => $bookData['id'],
                'name' => $bookData['name'],
                'icon' => $bookData['icon'], // ✅ added icon
                'class_id' => $bookData['class_id'],
            ]);

            foreach ($bookData['chapters'] as $chapterName) {
                Chapter::create([
                    'id' => $chapterId++,
                    'book_id' => $book->id,
                    'chapter_name' => $chapterName,
                ]);
            }
        }
    }
}
