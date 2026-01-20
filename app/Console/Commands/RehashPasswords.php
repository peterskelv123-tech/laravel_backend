<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RehashPasswords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rehash:passwords';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Rehash all user passwords using Bcrypt algorithm';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $users = User::all();
        
        $bar = $this->output->createProgressBar(count($users));
        
        $this->info('Starting password rehashing process...');
        
        foreach ($users as $user) {
            // Only rehash if not already using Bcrypt
            if (password_needs_rehash($user->password, PASSWORD_BCRYPT)) {
                $user->password = Hash::make($user->password);
                $user->save();
            }
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
        $this->info('Successfully rehashed passwords for '.count($users).' users!');
        
        return 0;
    }
}