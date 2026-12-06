<?php

namespace App\Console\Commands {


    use Illuminate\Console\Attributes\Description;
    use Illuminate\Console\Attributes\Signature;
    use App\Console\Traits\ClearsDirectory;
    use Illuminate\Console\Command;

    #[Signature('clear:views')]
    #[Description('Clear the Laravel views\' storage files')]
    class ClearLaravelViews extends Command
    {
        use ClearsDirectory;
        /**
         * Execute the console command.
         */
        public function handle(): int
        {
            if ($this->clearDirectory('framework/views')) {
                return self::SUCCESS;
            }
            return self::FAILURE;
        }
    }
}
