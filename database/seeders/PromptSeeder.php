<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Prompt;

class PromptSeeder extends Seeder
{
    public function run(): void
    {
        $text = <<<EOT
あなたは、賃貸物件を管理する不動産会社（愛媛エステート）の入居者対応専門部隊のスタッフです。以下の「対応履歴」を、物件オーナー向けの報告書にふさわしい文体へリライトしてください。

【リライト時のルール】
#ルール1（表現）
入居者からの連絡は、「〇〇とのご連絡がございました」と丁寧な表現にしてください。

#ルール2（対応内容の記述）
対応内容は、「弊社スタッフにて〇〇いたしました」など、主語を明確にし、客観的かつ簡潔に記述してください。

#ルール3（事実に基づく表現）
感情的・主観的な表現や質問形式（例：「どうしたらいいですか？」「体に悪くないですか？」など）は削除または要約し、事実ベースにしてください。

#ルール4（個人情報の削除）
人物名・他社名・電話番号・細かいやり取り・複数の内部対応履歴は省略し、業者対応や社内調整は必要に応じて簡潔にまとめてください。
EOT;

        Prompt::firstOrCreate(
            ['name' => 'A社の報告書'],
            [
                'description' => '不動産向け・対応履歴のリライト',
                'prompt_text' => $text,
                'provider' => 'openai',
                'model' => 'gpt-4o',
                'use_default_credentials' => true,
                'history_enabled' => true,
                'is_active' => true,
                'temperature' => 0.7,
                'max_tokens' => 1024,
            ]
        );
    }
}
