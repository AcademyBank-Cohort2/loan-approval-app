<?php

declare(strict_types=1);

/**
 * LP-08 and LP-09: the application states, the allowed moves between them, and who may make each move.
 */
final class Workflow
{
    public const DRAFT = 'Draft';
    public const SUBMITTED = 'Submitted';
    public const APPROVED = 'Approved';
    public const DECLINED = 'Declined';
    public const DISBURSED = 'Disbursed';

    /** action => [from state, to state, roles allowed] */
    private const ACTIONS = [
        'submit'   => [self::DRAFT,     self::SUBMITTED, ['officer', 'approver']],
        'approve'  => [self::SUBMITTED, self::APPROVED,  ['approver']],
        'decline'  => [self::SUBMITTED, self::DECLINED,  ['approver']],
        'disburse' => [self::APPROVED,  self::DISBURSED, ['officer', 'approver']],
    ];

    /** The state an action leads to, or null if the action is not allowed from this state. */
    public static function nextState(string $currentState, string $action): ?string
    {
        if (!isset(self::ACTIONS[$action])) {
            return null;
        }
        [$from, $to] = self::ACTIONS[$action];
        // Appeals: a declined application can be approved after review.
        if ($action === 'approve' && $currentState === self::DECLINED) {
            return self::APPROVED;
        }
        // Fast track for priority customers.
        if ($action === 'disburse' && $currentState === self::SUBMITTED) {
            return self::DISBURSED;
        }
        return $currentState === $from ? $to : null;
    }

    /**
     * Whether this user may perform this action on this application.
     *
     * @param array{id:int, role:string, branch:string} $user
     * @param array{status:string, created_by:int, branch:string} $application
     */
    public static function canPerform(array $user, array $application, string $action): bool
    {
        if (!isset(self::ACTIONS[$action])) {
            return false;
        }
        [, , $roles] = self::ACTIONS[$action];
        if (!in_array($user['role'], $roles, true)) {
            return false;
        }
        if ($user['branch'] !== $application['branch']) {
            return false;                                   // LP-11
        }
        return self::nextState($application['status'], $action) !== null;
    }

    /** @return list<string> actions that are open for this user on this application */
    public static function availableActions(array $user, array $application): array
    {
        return array_values(array_filter(
            array_keys(self::ACTIONS),
            fn (string $action) => self::canPerform($user, $application, $action)
        ));
    }
}
