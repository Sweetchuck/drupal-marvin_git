<?php

declare(strict_types=1);

namespace Drupal\marvin_git;

use Drupal\marvin_git\GitHook\CommandEvent as GitHookCommandEvent;
use Robo\Collection\CallableTask;
use Robo\State\Data as RoboState;
use Sweetchuck\GitHooksStdInputReader\ReaderFactory;

trait GitHookCommandTrait {

  abstract public function onEventMarvinGitHookAllTasksCollect(GitHookCommandEvent $event): void;

  protected function getTaskDefsGitHookAllInitStateDateBase(GitHookCommandEvent $event): array {
    $task = new CallableTask(
      function (RoboState $state) use ($event): int {
        $state['gitHookName'] = $event->gitHookName;
        $state['input'] = $event->input;
        $state['output'] = $event->output;

        // @todo Git stdInput ReaderFactory service.
        // @todo Use "sweetchuck/git" instead of "sweetchuck/git-hooks-stdinput-reader".
        $state['stdInputReader'] = ReaderFactory::createInstance(
          $event->gitHookName,
          $this->getStdInputFileHandler(),
        );

        return 0;
      },
      $event->collectionBuilder,
    );

    return [
      'Initialize-StateDataBase.marvin_git' => [
        'weight' => -999,
        'description' => 'Initializes basic state variables.',
        'task' => $task,
      ],
    ];
  }

  /**
   * @return resource
   */
  protected function getStdInputFileHandler() {
    return \STDIN;
  }

}
