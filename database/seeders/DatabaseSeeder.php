<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,

            ExamTypeSeeder::class,
            StudyLevelSeeder::class,
            StudyModeSeeder::class,
            DegreeTitleSeeder::class,
            LanguageSeeder::class,
            SchoolSeeder::class,
            GradeMappingSeeder::class,
            GradeSeeder::class,
            AcademicYearSeeder::class,
            //Next three positions have fixed order
            QualificationCategorySeeder::class,
            QualificationSeeder::class,
            QualificationScoreSeeder::class,

            MajorSeeder::class,
            RecruitmentSeeder::class,

            CandidateSeeder::class,
            RecruitmentApplicationSeeder::class,

            UserCertificateSeeder::class,
            DocumentTypeSeeder::class,
            UserDocumentSeeder::class,
        ]);
    }
}
