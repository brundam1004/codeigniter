<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TechNewsSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        // 1. Seed Users
        $users = [
            ['first_name' => 'Navadeep', 'last_name' => 'Sharma', 'email' => 'admin@technews.local', 'password' => password_hash('Admin@1234', PASSWORD_DEFAULT), 'role' => 'admin', 'bio' => 'Admin at TECHNEWS.', 'created_at' => $now, 'updated_at' => $now],
            ['first_name' => 'Ananya', 'last_name' => 'Rao', 'email' => 'editor@technews.local', 'password' => password_hash('Editor@1234', PASSWORD_DEFAULT), 'role' => 'editor', 'bio' => 'Editor at TECHNEWS.', 'created_at' => $now, 'updated_at' => $now],
            ['first_name' => 'Rohan', 'last_name' => 'Verma', 'email' => 'reporter@technews.local', 'password' => password_hash('Reporter@1234', PASSWORD_DEFAULT), 'role' => 'reporter', 'bio' => 'Reporter at TECHNEWS.', 'created_at' => $now, 'updated_at' => $now],
            ['first_name' => 'Priya', 'last_name' => 'Nair', 'email' => 'reader@technews.local', 'password' => password_hash('Reader@1234', PASSWORD_DEFAULT), 'role' => 'reader', 'bio' => 'Student reader.', 'created_at' => $now, 'updated_at' => $now],
        ];
        foreach ($users as $u) {
            if ($this->db->table('users')->where('email', $u['email'])->countAllResults() === 0) {
                $this->db->table('users')->insert($u);
            }
        }

        // 2. Seed Categories
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Hardware, software, and web development news.', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Cybersecurity', 'slug' => 'cybersecurity', 'description' => 'Network defense and data security updates.', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Artificial Intelligence', 'slug' => 'artificial-intelligence', 'description' => 'AI models, chips, and machine learning.', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Science', 'slug' => 'science', 'description' => 'Quantum computing, space, and research.', 'created_at' => $now, 'updated_at' => $now],
        ];
        foreach ($categories as $c) {
            if ($this->db->table('categories')->where('slug', $c['slug'])->countAllResults() === 0) {
                $this->db->table('categories')->insert($c);
            }
        }

        // 3. Seed 3 Articles
        $catMap = [];
        foreach ($this->db->table('categories')->get()->getResultArray() as $row) {
            $catMap[$row['slug']] = (int) $row['id'];
        }
        $userMap = [];
        foreach ($this->db->table('users')->get()->getResultArray() as $row) {
            $userMap[$row['role']] = (int) $row['id'];
        }

        $articles = [
            [
                'category_id'  => $catMap['artificial-intelligence'] ?? 1,
                'author_id'    => $userMap['editor'] ?? 1,
                'title'        => 'Next-Generation Neural Accelerators Bring Real-Time Reasoning to Edge Devices',
                'slug'         => 'next-gen-neural-accelerators-edge-devices',
                'summary'      => 'Low-wattage AI chips are enabling laptops and workstations to run intelligent assistants locally.',
                'content'      => "A new wave of dedicated neural processing units (NPUs) is changing how software developers build intelligent applications. Modern processors now integrate hardware pipelines capable of running language and vision models directly on local devices.\n\nFor students, universities, and engineering teams, on-device inference improves response speed while keeping sensitive data private.",
                'image'        => 'uploads/articles/ai-neural-chip.svg',
                'status'       => 'published',
                'is_featured'  => 1,
                'views'        => 120,
                'published_at' => $now,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'category_id'  => $catMap['cybersecurity'] ?? 1,
                'author_id'    => $userMap['reporter'] ?? 1,
                'title'        => 'Zero-Trust Authentication Standards Become Mandatory Across Enterprise Networks',
                'slug'         => 'zero-trust-authentication-enterprise-cloud',
                'summary'      => 'Security teams are replacing traditional passwords with continuous identity verification and role-based access control.',
                'content'      => "Traditional network defenses are giving way to zero-trust architectures as engineering teams connect from distributed locations. Every request must verify both device health and user identity.\n\nSecurity architects recommend starting with role-based access control, strong password hashing, and CSRF protection across web applications.",
                'image'        => 'uploads/articles/cyber-shield-datacenter.svg',
                'status'       => 'published',
                'is_featured'  => 0,
                'views'        => 95,
                'published_at' => $now,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'category_id'  => $catMap['technology'] ?? 1,
                'author_id'    => $userMap['admin'] ?? 1,
                'title'        => 'Modern PHP 8.2 and CodeIgniter 4 Architectures Power Fast Web Portals',
                'slug'         => 'modern-php-codeigniter-4-architectures-web-portals',
                'summary'      => 'Lightweight MVC frameworks remain popular for news portals thanks to clean routing and built-in security filters.',
                'content'      => "CodeIgniter 4 paired with PHP 8.2 delivers fast routing, structured MVC separation, database migrations, and built-in CSRF and output escaping tools.\n\nCombined with MySQL foreign-key constraints and Query Builder, modern PHP applications remain reliable and easy to maintain for coursework and production sites.",
                'image'        => 'uploads/articles/cloud-developer-ops.svg',
                'status'       => 'published',
                'is_featured'  => 0,
                'views'        => 80,
                'published_at' => $now,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        foreach ($articles as $a) {
            if ($this->db->table('articles')->where('slug', $a['slug'])->countAllResults() === 0) {
                $this->db->table('articles')->insert($a);
            }
        }
    }
}
