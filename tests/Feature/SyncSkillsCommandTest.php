<?php

use Illuminate\Support\Facades\File;

// The agent skill folders must be real copies of .ai/skills, never symlinks:
// git on Windows checks a symlink out as a text file and the skill disappears there.

test('the project skills are real copies in every agent folder', function () {
    foreach (['.claude/skills', '.agents/skills'] as $agentDir) {
        foreach (File::directories(base_path('.ai/skills')) as $skillDir) {
            $target = base_path($agentDir.'/'.basename($skillDir));

            expect(is_link($target))->toBeFalse("{$target} is a symlink")
                ->and(is_file($target.'/SKILL.md'))->toBeTrue("{$target}/SKILL.md is missing");
        }
    }

    $this->artisan('app:sync-skills', ['--check' => true])->assertSuccessful();
});

test('sync replaces a symlink with a copy and leaves the source alone', function () {
    $root = sys_get_temp_dir().'/sync-skills-'.uniqid();
    File::ensureDirectoryExists($root.'/.ai/skills/demo');
    File::put($root.'/.ai/skills/demo/SKILL.md', 'hello');
    File::ensureDirectoryExists($root.'/.claude/skills');
    symlink('../../.ai/skills/demo', $root.'/.claude/skills/demo');

    $this->artisan('app:sync-skills', ['--path' => $root, '--check' => true])->assertFailed();
    $this->artisan('app:sync-skills', ['--path' => $root])->assertSuccessful();

    expect(is_link($root.'/.claude/skills/demo'))->toBeFalse()
        ->and(File::get($root.'/.claude/skills/demo/SKILL.md'))->toBe('hello')
        ->and(File::get($root.'/.ai/skills/demo/SKILL.md'))->toBe('hello')
        ->and(is_dir($root.'/.agents'))->toBeFalse();

    $this->artisan('app:sync-skills', ['--path' => $root, '--check' => true])->assertSuccessful();

    File::deleteDirectory($root);
})->skip(PHP_OS_FAMILY === 'Windows', 'symlinks need admin rights on Windows');
