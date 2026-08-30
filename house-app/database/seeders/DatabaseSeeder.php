<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Admin\Models\Slide;
use Modules\Auth\Models\User;
use Modules\Billing\Models\Account;
use Modules\Billing\Models\Plan;
use Modules\Property\Database\Seeders\PropertyDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);
        $this->call(PropertyDatabaseSeeder::class);
        $this->seedPlans();
        $this->seedUsersAndAccount();
        $this->seedSlides();
    }

    private function seedPlans(): void
    {
        Plan::updateOrCreate(['slug' => 'free'], [
            'name' => 'ফ্রি',
            'price' => 0,
            'interval' => 'চিরকাল',
            'flat_limit' => 3,
            'features' => ['১টি বাড়ি', 'ভাড়া আদায় ট্র্যাকিং', 'ডিজিটাল রশিদ'],
            'is_featured' => false,
            'position' => 1,
        ]);

        Plan::updateOrCreate(['slug' => 'pro'], [
            'name' => 'প্রো',
            'price' => 299,
            'interval' => 'মাস',
            'flat_limit' => null,
            'features' => ['আনলিমিটেড বাড়ি ও ফ্ল্যাট', 'ইউটিলিটি বিল ভাগাভাগি', 'SMS রশিদ', 'মাসিক রিপোর্ট'],
            'is_featured' => true,
            'position' => 2,
        ]);
    }

    private function seedUsersAndAccount(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@cube.test'],
            [
                'name' => 'কিউব অ্যাডমিন',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '01700000000',
            ],
        );

        $tenant = User::updateOrCreate(
            ['email' => 'tenant@cube.test'],
            [
                'name' => 'জহির আহমেদ',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '01811111111',
            ],
        );

        $account = Account::updateOrCreate(
            ['name' => 'কিউব ডেমো'],
            [
                'owner_id' => $admin->id,
                'plan_id' => Plan::where('slug', 'pro')->value('id'),
                'status' => 'active',
            ],
        );

        $admin->forceFill(['account_id' => $account->id])->save();
        $tenant->forceFill(['account_id' => $account->id])->save();

        $admin->syncRoles(['super-admin']);
        $tenant->syncRoles(['tenant']);
    }

    private function seedSlides(): void
    {
        $slides = [
            [
                'eyebrow' => 'বাড়ি ১২/বি · ধানমন্ডি, ঢাকা',
                'title' => 'আগস্ট ২০২৬',
                'body' => null,
                'bullets' => implode("\n", [
                    'এ–১ · রহিম উদ্দিন · ৳১২,০০০ · পরিশোধিত',
                    'এ–২ · করিম মিয়া · ৳১০,৫০০ · বাকি',
                    'বি–১ · সালমা বেগম · ৳১৩,০০০ · পরিশোধিত',
                    'বি–২ · জহির আহমেদ · ৳৯,০০০ · আংশিক',
                ]),
                'cta_label' => null,
                'cta_url' => null,
                'show_stamp' => true,
                'stamp_text' => "হিসাব মিলেছে\n০৩·০৮·২৬",
                'position' => 1,
            ],
            [
                'eyebrow' => 'ডিজিটাল রশিদ',
                'title' => 'এক ক্লিকে রশিদ, সরাসরি মোবাইলে',
                'body' => 'ভাড়া আদায় হলে টিক দিন — রশিদ চলে যায় SMS বা হোয়াটসঅ্যাপে। ভাড়াটিয়াকে অ্যাপ নামাতে হয় না।',
                'bullets' => implode("\n", [
                    'পিডিএফ ও ছবি — দুই ফরম্যাটেই',
                    'বকেয়া থাকলে রশিদে আলাদা করে দেখায়',
                ]),
                'cta_label' => 'রশিদের নমুনা দেখুন',
                'cta_url' => '#',
                'show_stamp' => false,
                'stamp_text' => null,
                'position' => 2,
            ],
            [
                'eyebrow' => 'মাসিক রিপোর্ট',
                'title' => 'মাস শেষে হিসাব নিজেই তৈরি',
                'body' => 'কোন বাড়িতে কত আদায়, কত বকেয়া, কত খরচ — এক পেজে। প্রিন্ট বা ডাউনলোড করে রেখে দিন।',
                'bullets' => implode("\n", [
                    'আদায় বনাম লক্ষ্য',
                    'ফ্ল্যাটভিত্তিক বকেয়া',
                    'খরচের খাত অনুযায়ী ভাগ',
                ]),
                'cta_label' => null,
                'cta_url' => null,
                'show_stamp' => false,
                'stamp_text' => null,
                'position' => 3,
            ],
        ];

        foreach ($slides as $slide) {
            Slide::updateOrCreate(
                ['position' => $slide['position']],
                $slide + ['is_active' => true],
            );
        }
    }
}
