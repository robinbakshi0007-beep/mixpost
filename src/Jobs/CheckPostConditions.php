<?php

namespace Inovector\Mixpost\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Inovector\Mixpost\Models\Post;
use Inovector\Mixpost\Models\PostCondition;
use Inovector\Mixpost\SocialProviders\Meta\MetaProvider;
use Inovector\Mixpost\Facades\SocialProviderManager;

class CheckPostConditions implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        $postConditions = PostCondition::with('post.accounts')->where('is_processed', false)->get();

        foreach ($postConditions as $condition) {
            $post = $condition->post;

            foreach ($post->accounts as $account) {
                $provider = SocialProviderManager::connect($account->provider, $account->credentials);

                $metrics = $provider->getPostMetrics($account->provider_post_id);

                if ($this->conditionMet($condition, $metrics)) {
                    $provider->createComment($account->provider_post_id, $condition->comment_text);
                    $condition->update(['is_processed' => true]);
                }
            }
        }
    }

    protected function conditionMet(PostCondition $condition, array $metrics): bool
    {
        $metricValue = $metrics[$condition->metric] ?? 0;

        switch ($condition->operator) {
            case '>=':
                return $metricValue >= $condition->value;
            case '<=':
                return $metricValue <= $condition->value;
            case '==':
                return $metricValue == $condition->value;
            default:
                return false;
        }
    }
}
