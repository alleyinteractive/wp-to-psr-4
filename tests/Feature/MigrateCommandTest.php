<?php

namespace Alley\WpToPsr4\Tests\Feature;

use Alley\WpToPsr4\MigrateCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Process\Process;

class MigrateCommandTest extends TestCase
{
    public function test_it_can_migrate_fixtures()
    {
        $fixtures = __DIR__.'/../fixtures';

        // Copy the fixtures/before directory to a temporary directory.
        $tempDir = $fixtures.'/runtime';

        if (is_dir($tempDir)) {
            shell_exec("rm -rf $tempDir");
        }

        shell_exec("cp -r $fixtures/before $tempDir");

        $tester = new CommandTester(new MigrateCommand);

        $tester->execute([
            'path' => $tempDir,
            '--no-git' => true,
        ]);

        $tester->assertCommandIsSuccessful();

        $this->assertEquals($this->getMd5Sum("$fixtures/after"), $this->getMd5Sum($tempDir));
    }

    public function test_it_moves_paths_containing_spaces_with_git()
    {
        $previous = getcwd();
        $repository = sys_get_temp_dir().'/wp-to-psr-4 '.uniqid();

        mkdir($repository);
        (new Process(['cp', '-r', __DIR__.'/../fixtures/before', $repository.'/sub folder']))->mustRun();

        try {
            chdir($repository);

            (new Process(['git', 'init', '--quiet']))->mustRun();
            (new Process(['git', 'add', '.']))->mustRun();

            $tester = new CommandTester(new MigrateCommand);
            $tester->execute(['path' => $repository]);

            $tester->assertCommandIsSuccessful();

            $this->assertEquals(
                $this->getMd5Sum(__DIR__.'/../fixtures/after'),
                $this->getMd5Sum($repository.'/SubFolder'),
            );
        } finally {
            chdir($previous);
            (new Process(['rm', '-rf', $repository]))->mustRun();
        }
    }

    protected function getMd5Sum(string $dir): string
    {
        $previous = getcwd();

        chdir($dir);

        $md5 = trim(shell_exec('find . -type f -exec md5sum {} + | sort -k 2 | md5sum'));

        chdir($previous);

        return $md5;
    }
}
