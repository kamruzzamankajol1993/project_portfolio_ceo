<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $categories = [
            'Entrepreneur', 'CEO', 'Businessman', 'Startup Founder', 'Author',
            'Public Speaker', 'Digital Marketer', 'SEO Expert', 'Model', 'Actor',
            'Influencer', 'Content Creator', 'Investor', 'Business Coach', 'Consultant',
            'Real Estate Investor', 'Financial Advisor', 'Lawyer', 'Doctor', 'Professor',
            'Researcher', 'Journalist', 'Photographer', 'Graphic Designer', 'Fashion Designer',
            'Musician', 'Film Producer', 'Tech Entrepreneur', 'Personal Branding Expert',
            'Public Figure',
        ];

        $timestamp = now();

        foreach ($categories as $sortOrder => $name) {
            $slug = Str::slug($name);
            $existing = DB::table('industries')->where('slug', $slug)->first();

            if ($existing) {
                DB::table('industries')->where('id', $existing->id)->update([
                    'name' => $name,
                    'is_active' => true,
                    'sort_order' => $sortOrder + 1,
                    'updated_at' => $timestamp,
                ]);
                continue;
            }

            DB::table('industries')->insert([
                'name' => $name,
                'slug' => $slug,
                'description' => null,
                'icon' => null,
                'is_active' => true,
                'sort_order' => $sortOrder + 1,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        }
    }

    public function down(): void
    {
        // Keep these categories on rollback because they may already be in use by profiles.
    }
};
