<?php

declare(strict_types=1);

namespace Drupal\marvin_git\GitHook;

use Drupal\marvin\CommandEvent as BaseCommandEvent;

/**
 * @see \Drupal\marvin_git_product\GitHookCommandBase::execute
 */
class CommandEvent extends BaseCommandEvent {

  public const string EVENT_ALL_TASKS_COLLECT = 'marvin.git-hook.all.tasks.collect';

  public const string EVENT_ALL_TASKS_ALTER = 'marvin.git-hook.all.tasks.alter';

  public const string EVENT_APPLYPATCH_MSG_TASKS_COLLECT = 'marvin.git-hook.applypatch-msg.tasks.collect';

  public const string EVENT_APPLYPATCH_MSG_TASKS_ALTER = 'marvin.git-hook.applypatch-msg.tasks.alter';

  public const string EVENT_COMMIT_MSG_TASKS_COLLECT = 'marvin.git-hook.commit-msg.tasks.collect';

  public const string EVENT_COMMIT_MSG_TASKS_ALTER = 'marvin.git-hook.commit-msg.tasks.alter';

  public const string EVENT_POST_APPLYPATCH_TASKS_COLLECT = 'marvin.git-hook.post-applypatch.tasks.collect';

  public const string EVENT_POST_APPLYPATCH_TASKS_ALTER = 'marvin.git-hook.post-applypatch.tasks.alter';

  public const string EVENT_POST_CHECKOUT_TASKS_COLLECT = 'marvin.git-hook.post-checkout.tasks.collect';

  public const string EVENT_POST_CHECKOUT_TASKS_ALTER = 'marvin.git-hook.post-checkout.tasks.alter';

  public const string EVENT_POST_COMMIT_TASKS_COLLECT = 'marvin.git-hook.post-commit.tasks.collect';

  public const string EVENT_POST_COMMIT_TASKS_ALTER = 'marvin.git-hook.post-commit.tasks.alter';

  public const string EVENT_POST_MERGE_TASKS_COLLECT = 'marvin.git-hook.post-merge.tasks.collect';

  public const string EVENT_POST_MERGE_TASKS_ALTER = 'marvin.git-hook.post-merge.tasks.alter';

  public const string EVENT_POST_RECEIVE_TASKS_COLLECT = 'marvin.git-hook.post-receive.tasks.collect';

  public const string EVENT_POST_RECEIVE_TASKS_ALTER = 'marvin.git-hook.post-receive.tasks.alter';

  public const string EVENT_POST_REWRITE_TASKS_COLLECT = 'marvin.git-hook.post-rewrite.tasks.collect';

  public const string EVENT_POST_REWRITE_TASKS_ALTER = 'marvin.git-hook.post-rewrite.tasks.alter';

  public const string EVENT_POST_UPDATE_TASKS_COLLECT = 'marvin.git-hook.post-update.tasks.collect';

  public const string EVENT_POST_UPDATE_TASKS_ALTER = 'marvin.git-hook.post-update.tasks.alter';

  public const string EVENT_PRE_APPLYPATCH_TASKS_COLLECT = 'marvin.git-hook.pre-applypatch.tasks.collect';

  public const string EVENT_PRE_APPLYPATCH_TASKS_ALTER = 'marvin.git-hook.pre-applypatch.tasks.alter';

  public const string EVENT_PRE_AUTO_GC_TASKS_COLLECT = 'marvin.git-hook.pre-auto-gc.tasks.collect';

  public const string EVENT_PRE_AUTO_GC_TASKS_ALTER = 'marvin.git-hook.pre-auto-gc.tasks.alter';

  public const string EVENT_PRE_COMMIT_TASKS_COLLECT = 'marvin.git-hook.pre-commit.tasks.collect';

  public const string EVENT_PRE_COMMIT_TASKS_ALTER = 'marvin.git-hook.pre-commit.tasks.alter';

  public const string EVENT_PREPARE_COMMIT_MSG_TASKS_COLLECT = 'marvin.git-hook.prepare-commit-msg.tasks.collect';

  public const string EVENT_PREPARE_COMMIT_MSG_TASKS_ALTER = 'marvin.git-hook.prepare-commit-msg.tasks.alter';

  public const string EVENT_PRE_PUSH_TASKS_COLLECT = 'marvin.git-hook.pre-push.tasks.collect';

  public const string EVENT_PRE_PUSH_TASKS_ALTER = 'marvin.git-hook.pre-push.tasks.alter';

  public const string EVENT_PRE_REBASE_TASKS_COLLECT = 'marvin.git-hook.pre-rebase.tasks.collect';

  public const string EVENT_PRE_REBASE_TASKS_ALTER = 'marvin.git-hook.pre-rebase.tasks.alter';

  public const string EVENT_PRE_RECEIVE_TASKS_COLLECT = 'marvin.git-hook.pre-receive.tasks.collect';

  public const string EVENT_PRE_RECEIVE_TASKS_ALTER = 'marvin.git-hook.pre-receive.tasks.alter';

  public const string EVENT_PUSH_TO_CHECKOUT_TASKS_COLLECT = 'marvin.git-hook.push-to-checkout.tasks.collect';

  public const string EVENT_PUSH_TO_CHECKOUT_TASKS_ALTER = 'marvin.git-hook.push-to-checkout.tasks.alter';

  public const string EVENT_UPDATE_TASKS_COLLECT = 'marvin.git-hook.update.tasks.collect';

  /**
   * @phpstan-param "tasks.collect"|"tasks.alter" $action
   */
  public static function getGitHookEventName(string $gitHookName, string $action): string {
    $pairs = [
      '-' => '_',
      '.' => '_',
    ];

    $constantName = sprintf(
      'EVENT_%s_%s',
      strtoupper(strtr($gitHookName, $pairs)),
      strtoupper(strtr($action, $pairs)),
    );

    return constant(static::class . '::' . $constantName);
  }

}
