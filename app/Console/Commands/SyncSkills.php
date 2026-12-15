<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * The project's own skills live in .ai/skills/. Claude Code reads them from .claude/skills/,
 * Codex and others from .agents/skills/. Laravel Boost links those to .ai/skills/ with
 * symlinks, but git on Windows checks a symlink out as a small text file, and the skills
 * vanish there. This command puts real copies in their place. It runs after boost:update.
 */
#[Signature('app:sync-skills {--check : Only report what is missing or different} {--path= : Project folder (default: this project)}')]
#[Description('Copy the project skills from .ai/skills into the agent folders, replacing symlinks')]
class SyncSkills extends Command
{
    /** @var list<string> */
    public const AGENT_DIRS = ['.claude/skills', '.agents/skills'];

    public function handle(): int
    {
        $root = rtrim((string) ($this->option('path') ?: base_path()), '/\\');
        $source = $root.'/.ai/skills';

        if (! is_dir($source)) {
            $this->info('No .ai/skills folder: nothing to do.');

            return self::SUCCESS;
        }

        $problems = [];

        foreach (File::directories($source) as $skillDir) {
            $name = basename($skillDir);

            foreach (self::AGENT_DIRS as $agentDir) {
                if (! is_dir($root.'/'.dirname($agentDir))) {
                    continue;
                }

                $target = $root.'/'.$agentDir.'/'.$name;

                if (! is_link($target) && is_dir($target) && self::sameContents($skillDir, $target)) {
                    continue;
                }

                if ($this->option('check')) {
                    $problems[] = "{$agentDir}/{$name}";

                    continue;
                }

                self::remove($target);
                File::copyDirectory($skillDir, $target);
                $this->line("Copied {$agentDir}/{$name}");
            }
        }

        if ($problems !== []) {
            $this->error('Not a real copy of .ai/skills (run php artisan app:sync-skills): '.implode(', ', $problems));

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    /** Removes a file, a symlink (without touching what it points to) or a folder. */
    private static function remove(string $path): void
    {
        if (is_link($path)) {
            // A directory symlink on Windows is removed with rmdir, elsewhere with unlink.
            @unlink($path) || @rmdir($path);

            return;
        }

        if (is_dir($path)) {
            File::deleteDirectory($path);
        } elseif (file_exists($path)) {
            File::delete($path);
        }
    }

    private static function sameContents(string $left, string $right): bool
    {
        $list = function (string $dir): array {
            $files = [];

            foreach (File::allFiles($dir, true) as $file) {
                $files[str_replace('\\', '/', $file->getRelativePathname())] = hash_file('sha256', $file->getPathname());
            }

            ksort($files);

            return $files;
        };

        return $list($left) === $list($right);
    }
}
