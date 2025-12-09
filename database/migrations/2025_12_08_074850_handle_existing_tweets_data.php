<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class HandleExistingTweetsData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Check if there are any tweets without shortcut_id
        $tweetsWithoutContext = DB::table('tweets')->whereNull('shortcut_id')->count();
        
        if ($tweetsWithoutContext > 0) {
            // Option 1: Create a default "General" context for orphaned tweets
            $defaultContextId = DB::table('shortcuts')->insertGetId([
                'title' => 'عام',
                'body' => 'سياق عام للتغريدات',
                'icon' => 'fas fa-comments',
                'color' => '#9099A3, #7E8994',
                'user_id' => 1, // Assuming admin user ID is 1
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            // Assign all orphaned tweets to the default context
            DB::table('tweets')
                ->whereNull('shortcut_id')
                ->update(['shortcut_id' => $defaultContextId]);
        }
        
        // Make shortcut_id non-nullable after handling existing data
        DB::statement('ALTER TABLE tweets MODIFY shortcut_id BIGINT UNSIGNED NOT NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Make shortcut_id nullable again
        DB::statement('ALTER TABLE tweets MODIFY shortcut_id BIGINT UNSIGNED NULL');
    }
}
