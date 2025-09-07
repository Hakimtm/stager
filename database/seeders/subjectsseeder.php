<?php

namespace Database\Seeders;

use App\Models\SubjectsModel;
use Illuminate\Database\Seeder;

class subjectsseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'Niveau 1' => [
                'core' => ['Langue arabe', 'Langue française', 'Mathématiques', 'Éducation islamique', 'Éducation artistique'],
                'additional' => ['Langue anglaise', 'Informatique', 'Activités parascolaires'],
            ],
            'Niveau 2' => [
                'core' => ['Langue arabe', 'Langue française', 'Mathématiques', 'Éducation islamique', 'Éducation artistique'],
                'additional' => ['Langue anglaise', 'Informatique', 'Théâtre', 'Musique'],
            ],
            'Niveau 3' => [
                'core' => ['Langue arabe', 'Langue française', 'Mathématiques', 'Éducation islamique', 'Sciences', 'Éducation artistique'],
                'additional' => ['Langue anglaise', 'Informatique', 'Développement personnel', 'Citoyenneté'],
            ],
            'Niveau 4' => [
                'core' => ['Langue arabe', 'Langue française', 'Mathématiques', 'Éducation islamique', 'Sciences', 'Éducation artistique'],
                'additional' => ['Langue anglaise', 'Informatique', 'Activités culturelles'],
            ],
            'Niveau 5' => [
                'core' => ['Langue arabe', 'Langue française', 'Mathématiques', 'Éducation islamique', 'Sciences', 'Éducation artistique'],
                'additional' => ['Langue anglaise', 'Informatique', 'Robotique', 'Programmation'],
            ],
            'Niveau 6' => [
                'core' => ['Langue arabe', 'Langue française', 'Mathématiques', 'Éducation islamique', 'Sciences', 'Éducation artistique'],
                'additional' => ['Langue anglaise', 'Informatique', 'Préparation au collège'],
            ],
        ];
        
        

        foreach ($data as $level => $subjects) {
            foreach ($subjects as $type => $list) {
                foreach ($list as $subject) {
                    SubjectsModel::create([
                        'level' => $level,
                        'subject' => $subject,
                        'type' => $type,
                    ]);
                }
            }
        }
    }
}
