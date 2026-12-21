<?php

namespace App\Http\Traits {

	trait ChecksApplicationSettings
	{
        /**
         * Runs `abort_if()` when a settings value is disabled (`false`)
         *
         * @param string $key
         * @param int    $code
         *
         * @return void
         */
        public function abortWhenDisabled(string $key, int $code = 404): void
        {
            abort_if(!$this->settings[$key], code: $code);
        }
	}
}
