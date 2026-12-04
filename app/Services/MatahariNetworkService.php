<?php

namespace App\Services;

use App\Models\NetworkNode;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class MatahariNetworkService
{
    public function __construct(private readonly RuleConfigService $rules) {}

    public function getCompanyRoot(): User
    {
        $rootCode = strtoupper(trim((string) $this->rules->get('company_root_code', 'MBAHKUNG')));

        $root = User::query()
            ->whereRaw('UPPER(member_code) = ?', [$rootCode])
            ->first();

        if (! $root) {
            $root = User::query()->where('is_company_root', true)->firstOrFail();
        }

        return $root;
    }

    public function resolveSponsor(?string $code): User
    {
        $clean = strtoupper(trim((string) $code));

        if ($clean !== '') {
            $found = User::query()
                ->whereRaw('UPPER(member_code) = ?', [$clean])
                ->where('role', 'member')
                ->where('is_active', true)
                ->first();

            if ($found && $found->networkNode) {
                return $found;
            }
        }

        return $this->getCompanyRoot();
    }

    public function findActiveMemberByCode(?string $code): ?User
    {
        $clean = strtoupper(trim((string) $code));
        if ($clean === '') {
            return null;
        }

        return User::query()
            ->whereRaw('UPPER(member_code) = ?', [$clean])
            ->where('role', 'member')
            ->where('is_active', true)
            ->whereHas('networkNode')
            ->first();
    }

    public function attachMember(User $member, User $sponsor): NetworkNode
    {
        $sponsorNode = $sponsor->networkNode;
        if (! $sponsorNode) {
            $sponsorNode = NetworkNode::create([
                'user_id' => $sponsor->id,
                'sponsor_id' => null,
                'level' => 0,
                'sponsor_path' => '/'.$sponsor->id.'/',
                'joined_at' => $sponsor->activated_at ?? now(),
            ]);
        }

        return NetworkNode::create([
            'user_id' => $member->id,
            'sponsor_id' => $sponsor->id,
            'level' => $sponsorNode->level + 1,
            'sponsor_path' => $sponsorNode->sponsor_path.$member->id.'/',
            'joined_at' => $member->activated_at ?? now(),
        ]);
    }

    public function getDownlineQuery(User $root, ?int $generation = null, ?string $search = null): Builder
    {
        $rootNode = $root->networkNode;
        if (! $rootNode) {
            return NetworkNode::query()->whereRaw('1 = 0');
        }

        $query = NetworkNode::query()
            ->with(['user', 'sponsor'])
            ->where('sponsor_path', 'like', $rootNode->sponsor_path.'%')
            ->where('user_id', '!=', $root->id);

        if ($generation !== null && $generation > 0) {
            $query->where('level', $rootNode->level + $generation);
        }

        if ($search !== null && trim($search) !== '') {
            $term = '%'.trim($search).'%';
            $query->whereHas('user', function (Builder $q) use ($term): void {
                $q->where('member_code', 'like', $term)
                    ->orWhere('name', 'like', $term)
                    ->orWhere('phone', 'like', $term);
            });
        }

        return $query->orderBy('level')->orderByDesc('joined_at');
    }

    /**
     * Returns [generation => count] e.g. [1 => 3, 2 => 5, ...]
     */
    public function getGenerationSummary(User $root): array
    {
        $rootNode = $root->networkNode;
        if (! $rootNode) {
            return [];
        }

        $rows = NetworkNode::query()
            ->select('level', DB::raw('COUNT(*) as total'))
            ->where('sponsor_path', 'like', $rootNode->sponsor_path.'%')
            ->where('user_id', '!=', $root->id)
            ->groupBy('level')
            ->orderBy('level')
            ->get();

        $summary = [];
        foreach ($rows as $row) {
            $gen = (int) $row->level - $rootNode->level;
            if ($gen > 0) {
                $summary[$gen] = (int) $row->total;
            }
        }

        return $summary;
    }

    /**
     * Build hierarchical Matahari tree array for the prepared Visual Tree view.
     */
    public function getVisualTree(User $root, int $maxDepth = 3): array
    {
        $rootNode = $root->networkNode;
        if (! $rootNode) {
            return [
                'user' => $root,
                'generation' => 0,
                'children' => [],
                'direct_count' => 0,
            ];
        }

        $nodes = NetworkNode::query()
            ->with('user')
            ->where('sponsor_path', 'like', $rootNode->sponsor_path.'%')
            ->where('level', '<=', $rootNode->level + $maxDepth)
            ->orderBy('level')
            ->orderBy('id')
            ->get();

        $groupedBySponsor = $nodes->where('user_id', '!=', $root->id)->groupBy('sponsor_id');

        $build = function (User $currentUser, int $generation) use (&$build, $groupedBySponsor, $maxDepth): array {
            $directNodes = $groupedBySponsor->get($currentUser->id, collect());
            $children = [];

            if ($generation < $maxDepth) {
                foreach ($directNodes as $childNode) {
                    if ($childNode->user) {
                        $children[] = $build($childNode->user, $generation + 1);
                    }
                }
            }

            return [
                'user' => $currentUser,
                'generation' => $generation,
                'direct_count' => $directNodes->count(),
                'children' => $children,
            ];
        };

        return $build($root, 0);
    }
}
