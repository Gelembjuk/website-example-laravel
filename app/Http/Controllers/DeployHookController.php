<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

/**
 * Runs the after-deploy commands on hosting where you cannot run them
 * yourself (FTP only, no SSH). deploy/deploy-ftp.sh calls it with curl.
 *
 * It is off unless DEPLOY_HOOK_TOKEN in .env is at least 32 characters, and
 * it only ever runs this fixed list: nothing from the request is executed.
 */
class DeployHookController extends Controller
{
    /** @var list<array{0: string, 1: array<string, mixed>}> */
    private const array COMMANDS = [
        ['migrate', ['--force' => true]],
        ['storage:link', ['--force' => true]],
        ['optimize:clear', []],
        ['optimize', []],
        ['queue:restart', []],
    ];

    public function __invoke(Request $request): Response
    {
        $token = (string) config('site.deploy_hook_token');

        abort_if(strlen($token) < 32, 404);
        abort_unless(hash_equals($token, (string) $request->header('X-Deploy-Token')), 403);

        $output = '';

        foreach (self::COMMANDS as [$command, $arguments]) {
            $status = Artisan::call($command, $arguments);
            $output .= "$ php artisan {$command} -> exit {$status}\n".Artisan::output()."\n";

            if ($status !== 0) {
                Log::error('Deploy hook failed', ['command' => $command, 'output' => $output]);

                return response($output, 500)->header('Content-Type', 'text/plain');
            }
        }

        Log::info('Deploy hook ran');

        return response($output)->header('Content-Type', 'text/plain');
    }
}
