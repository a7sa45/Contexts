<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Shortcut;
use App\Models\Comment;
use App\Models\Tweet;
use App\Models\TweetComment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'bio' => 'مدير الموقع - أهلاً بكم في منصة سياق',
            'url' => 'https://example.com',
            'photo_url' => 'https://ui-avatars.com/api/?name=Admin+User&background=random',
        ]);

        // Create regular users
        $users = User::factory(10)->create();
        
        // Add admin to users array
        $allUsers = $users->push($admin);

        // Create shortcuts for each user
        foreach ($allUsers as $user) {
            $shortcuts = Shortcut::factory(rand(3, 8))->create([
                'user_id' => $user->id,
            ]);

            // Add comments to shortcuts from random users
            foreach ($shortcuts as $shortcut) {
                $commentCount = rand(0, 5);
                for ($i = 0; $i < $commentCount; $i++) {
                    Comment::factory()->create([
                        'shortcut_id' => $shortcut->id,
                        'user_id' => $allUsers->random()->id,
                    ]);
                }

                // Add random likes
                $likeCount = rand(0, 8);
                $likers = $allUsers->random(min($likeCount, $allUsers->count()));
                foreach ($likers as $liker) {
                    $shortcut->like($liker->id);
                }
            }
        }

        // Create tweets for each user
        foreach ($allUsers as $user) {
            $tweets = Tweet::factory(rand(2, 6))->create([
                'user_id' => $user->id,
            ]);

            // Add comments to tweets from random users
            foreach ($tweets as $tweet) {
                $commentCount = rand(0, 4);
                for ($i = 0; $i < $commentCount; $i++) {
                    TweetComment::factory()->create([
                        'tweet_id' => $tweet->id,
                        'user_id' => $allUsers->random()->id,
                    ]);
                }

                // Add random likes
                $likeCount = rand(0, 8);
                $likers = $allUsers->random(min($likeCount, $allUsers->count()));
                foreach ($likers as $liker) {
                    $tweet->like($liker->id);
                }
            }
        }

        $this->command->info('تم إنشاء البيانات التجريبية بنجاح!');
        $this->command->info('المستخدمين: ' . User::count());
        $this->command->info('السياقات: ' . Shortcut::count());
        $this->command->info('التعليقات: ' . Comment::count());
        $this->command->info('التغريدات: ' . Tweet::count());
        $this->command->info('تعليقات التغريدات: ' . TweetComment::count());
        $this->command->info('');
        $this->command->info('بيانات تسجيل الدخول للمدير:');
        $this->command->info('Email: admin@example.com');
        $this->command->info('Password: password');
    }
}
