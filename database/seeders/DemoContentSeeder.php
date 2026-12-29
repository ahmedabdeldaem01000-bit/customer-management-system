<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Contact;
use App\Models\Category;
use App\Models\Like;
use App\Models\Rating;
use App\Models\User;
use App\Models\View;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

/**
 * Showcase content for the demo: real looking authors, categories, articles,
 * comments, ratings and views instead of factory lorem ipsum.
 *
 * The database schema is untouched - this seeder only replaces rows.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->clearPlaceholderRows();

        $authors = $this->createAuthors();
        $categories = $this->createCategories();
        $this->createReaders();
        $this->createArticles($authors, $categories);
        $this->createMessages();
    }

    private function clearPlaceholderRows(): void
    {
        Contact::query()->delete();
        Wishlist::query()->delete();
        Like::query()->delete();
        Rating::query()->delete();
        View::query()->delete();
        Article::query()->delete();
        Category::query()->delete();
    }

    /**
     * @return array<string, User> keyed by email
     */
    private function createAuthors(): array
    {
        $rows = [
            [
                'name' => 'Ahmed Abdeldayem',
                'email' => 'Auhtor@email.com',
                'avatar' => 'https://i.pravatar.cc/150?img=12',
                'description' => 'Backend developer, writes about Laravel, databases and shipping software that stays up.',
            ],
            [
                'name' => 'Sara Mostafa',
                'email' => 'sara.mostafa@example.com',
                'avatar' => 'https://i.pravatar.cc/150?img=47',
                'description' => 'Frontend engineer. Design systems, accessibility and the small details that make a page feel fast.',
            ],
            [
                'name' => 'Omar Khaled',
                'email' => 'omar.khaled@example.com',
                'avatar' => 'https://i.pravatar.cc/150?img=33',
                'description' => 'Product manager turned writer. Covers startups, pricing and building the right thing first.',
            ],
            [
                'name' => 'Nour El-Sayed',
                'email' => 'nour.elsayed@example.com',
                'avatar' => 'https://i.pravatar.cc/150?img=5',
                'description' => 'UI designer in Cairo. Writes about typography, layout and interface research.',
            ],
            [
                'name' => 'Youssef Ibrahim',
                'email' => 'youssef.ibrahim@example.com',
                'avatar' => 'https://i.pravatar.cc/150?img=20',
                'description' => 'Mobile developer. Flutter and native Android, performance and offline first apps.',
            ],
            [
                'name' => 'Mariam Adel',
                'email' => 'mariam.adel@example.com',
                'avatar' => 'https://i.pravatar.cc/150?img=60',
                'description' => 'Data analyst. Turns messy spreadsheets into dashboards people actually open.',
            ],
        ];

        $authors = [];

        foreach ($rows as $row) {
            $author = User::firstOrNew(['email' => $row['email']]);
            $author->fill([
                'name' => $row['name'],
                'phone' => $author->phone ?: null,
                'image' => $row['avatar'],
                'description' => $row['description'],
                'rule_id' => 2,
                'email_verified_at' => now(),
            ]);

            if (! $author->exists) {
                $author->password = Hash::make('Aa@11111');
            }

            $author->save();
            $authors[$row['email']] = $author;
        }

        return $authors;
    }

    /**
     * @return array<string, Category> keyed by name
     */
    private function createCategories(): array
    {
        $rows = [
            ['Programming', 'Laravel, PHP and the craft of writing code that other people can read.', 'https://picsum.photos/id/0/1200/800'],
            ['Technology', 'Tools, platforms and the engineering behind products people use every day.', 'https://picsum.photos/id/180/1200/800'],
            ['Design', 'Interface design, typography and the decisions behind a clean screen.', 'https://picsum.photos/id/366/1200/800'],
            ['Artificial Intelligence', 'Models, prompts and what actually works outside a demo.', 'https://picsum.photos/id/201/1200/800'],
            ['Startups', 'Ideas, pricing, hiring and the first hundred customers.', 'https://picsum.photos/id/1015/1200/800'],
            ['Mobile Apps', 'iOS, Android, Flutter and building for a small screen first.', 'https://picsum.photos/id/160/1200/800'],
            ['Security', 'Keeping user data safe without making the product painful to use.', 'https://picsum.photos/id/1050/1200/800'],
            ['Career', 'Growth, interviews and the habits that compound over years.', 'https://picsum.photos/id/1005/1200/800'],
            ['Data', 'Analytics, dashboards and reporting that people trust.', 'https://picsum.photos/id/445/1200/800'],
        ];

        $categories = [];

        foreach ($rows as $row) {
            $categories[$row[0]] = Category::create([
                'name' => $row[0],
                'description' => $row[1],
                'image' => $row[2],
            ]);
        }

        return $categories;
    }

    /**
     * A few inbox messages so the dashboard's message panel shows real content.
     */
    private function createMessages(): void
    {
        $rows = [
            [
                'name' => 'هشام فؤاد',
                'email' => 'hisham.fouad@example.com',
                'phone' => '01001234567',
                'subject' => 'سؤال عن رفع الصور',
                'message' => 'مساء الخير، عندي سؤال بسيط: أقصى حجم للصورة الواحدة في المقال قد إيه؟ وهل بيتم ضغطها أوتوماتيك ولا لأ؟',
                'hours_ago' => 5,
            ],
            [
                'name' => 'Dina Kamal',
                'email' => 'dina.kamal@example.com',
                'phone' => '01122334455',
                'subject' => 'Adding a second editor',
                'message' => 'We are three editors and one admin. Can I create separate accounts for the other two with the same publishing rights?',
                'hours_ago' => 26,
            ],
            [
                'name' => 'مصطفى الشريف',
                'email' => 'mostafa.sherif@example.com',
                'phone' => '01233445566',
                'subject' => 'طلب عرض سعر',
                'message' => 'محتاج أعرف تكلفة تركيب النظام على سيرفر خاص بينا، وكام مدة التنفيذ تقريبًا. شكرًا.',
                'hours_ago' => 51,
            ],
            [
                'name' => 'Rania Adel',
                'email' => 'rania.adel@example.com',
                'phone' => '01099887766',
                'subject' => 'Arabic search',
                'message' => 'Does the search handle Arabic words with different forms, or is it an exact match only? Trying it on the demo returned a few results I did not expect.',
                'hours_ago' => 73,
            ],
        ];

        foreach ($rows as $row) {
            $contact = Contact::create([
                'name' => $row['name'],
                'email' => $row['email'],
                'phone' => $row['phone'],
                'subject' => $row['subject'],
                'message' => $row['message'],
            ]);
            $contact->created_at = Carbon::now()->subHours($row['hours_ago']);
            $contact->updated_at = $contact->created_at;
            $contact->save();
        }
    }

    /**
     * Readers with Arabic names, used for the comments so the demo reads like
     * an Arabic product instead of a faker dump.
     */
    private function createReaders(): void
    {
        $rows = [
            ['name' => 'منى فتحي', 'email' => 'mona.fathy@example.com'],
            ['name' => 'أحمد الشناوي', 'email' => 'ahmed.elshenawy@example.com'],
            ['name' => 'ياسمين عبد الله', 'email' => 'yasmin.abdelrahman@example.com'],
            ['name' => 'كريم منصور', 'email' => 'karim.mansour@example.com'],
            ['name' => 'هبة سليم', 'email' => 'heba.selim@example.com'],
            ['name' => 'طارق عز الدين', 'email' => 'tarek.ezzeldin@example.com'],
            ['name' => 'سلمى رشدي', 'email' => 'salma.roshdy@example.com'],
            ['name' => 'محمود الغندور', 'email' => 'mahmoud.elghandour@example.com'],
        ];

        foreach ($rows as $row) {
            $user = User::firstOrNew(['email' => $row['email']]);
            $user->name = $row['name'];
            $user->rule_id = 1;
            $user->password = $user->password ?: Hash::make('Aa@11111');
            $user->image = $user->image ?: 'https://i.pravatar.cc/160?u=' . md5($row['email']);
            $user->save();
        }
    }

    private function createArticles(array $authors, array $categories): void
    {
        $articles = [
            [
                'title' => 'دليل عملي لبناء أول تطبيق Laravel في أسبوع',
                'author' => 'Auhtor@email.com',
                'image' => 'https://picsum.photos/id/0/1200/800',
                'categories' => ['Programming', 'Technology'],
                'days_ago' => 2,
                'content' => "أول ما تبدأ في Laravel بتحس إن كل حاجة موجودة، وده بالظبط اللي بيوقّفك: في migrations و seeders و middleware و policies، ومش عارف تبدأ منين. الطريقة اللي بتنجح هي إنك تبني مسار واحد كامل من غير ما تلمس حاجة تانية.\n\nابدأ بجدول واحد بس، وخلّيه هو اللي بيعرّف شكل التطبيق. اعمل migration للـ articles، وبعدها model بعلاقات بسيطة، وبعدها controller بثلاث ميثودز: index و store و show. لما المسار ده يشتغل من أول الطلب لحد العرض، تكون فهمت دورة حياة الريكوست في Laravel أكتر من أي كورس ساعة كاملة.\n\nاليوم الثالث خصّصه للـ validation. أغلب الباجات اللي بتظهر بعد الإطلاق سببها إن فيه input دخل الداتابيز من غير تحقق. استخدم FormRequest وخلّي قواعد التحقق في مكان واحد بدل ما تتكرر في كل controller. بعد كده الـ authorization، وبعدها بس ابدأ تفكر في الشكل والـ CSS.",
            ],
            [
                'title' => 'How We Cut Our Page Load Time by 60%',
                'author' => 'sara.mostafa@example.com',
                'image' => 'https://picsum.photos/id/180/1200/800',
                'categories' => ['Technology', 'Design'],
                'days_ago' => 5,
                'content' => "The dashboard took eight seconds to become usable. Not to load - to become usable, which is the number that matters. We started with a measurement pass instead of guesses, and the profile was boring: one hero image at 2.4 MB, four web fonts, and a JavaScript bundle that shipped the entire component library to render a table.\n\nWe compressed the image and served it in a modern format with explicit width and height. That alone removed the largest layout shift. We kept two fonts instead of four and loaded them with display swap so text paints immediately.\n\nThe bundle was the interesting part. Splitting the chart library behind a dynamic import cut the initial payload by half, and the page no longer blocked on code most visitors never triggered. Total blocking time dropped from 1.9 seconds to 400 milliseconds on a mid range Android phone.\n\nThe lesson is unglamorous: measure on the device your users actually hold, fix the largest item first, and re-measure. Almost none of our wins came from a new framework.",
            ],
            [
                'title' => 'تصميم واجهات المستخدم: من الفكرة إلى النموذج الأولي',
                'author' => 'nour.elsayed@example.com',
                'image' => 'https://picsum.photos/id/366/1200/800',
                'categories' => ['Design', 'Technology'],
                'days_ago' => 9,
                'content' => "الفرق بين تصميم حلو وتصميم شغّال إن التاني اتبني على قرارات واضحة. قبل ما تفتح Figma، اكتب في سطر واحد مين المستخدم وإيه المهمة اللي جاي يعملها. لو مش قادر تكتبها في سطر، المشكلة في الفكرة مش في التصميم.\n\nبعد كده ارسم بالورقة والقلم خمس نسخ سريعة للشاشة. الرسم اليدوي بيخليك تجرب ترتيب العناصر قبل ما تتعلق بتفاصيل الألوان. لما توصل لنسخة ترتيبها منطقي، انقلها للنموذج الأولي.\n\nفي النموذج، ابدأ بالشبكة والمسافات قبل الخطوط والألوان. المسافات المتسقة بتخلي الشكل منظم حتى لو الألوان عادية، والعكس مش صحيح. جرّب الشاشة على مقاس موبايل حقيقي من أول يوم، مش في الآخر.",
            ],
            [
                'title' => 'What Actually Changed in Modern AI Models This Year',
                'author' => 'omar.khaled@example.com',
                'image' => 'https://picsum.photos/id/201/1200/800',
                'categories' => ['Artificial Intelligence', 'Technology'],
                'days_ago' => 12,
                'content' => "Most of the public conversation about AI this year was about benchmarks. The more useful shift was quieter: models got better at following a long set of instructions without losing the middle of it, and cheaper to run for the same quality.\n\nThat second part changes products more than the first. When a request costs a tenth of what it did, features that were too expensive to ship become ordinary: summarising every support ticket, tagging every document, drafting a reply before a human reads the message.\n\nThe teams getting value are not the ones with the cleverest prompt. They are the ones who measured a baseline, defined what a good answer looks like, and built a review step so a wrong answer is caught before it reaches a customer. Everything else is a demo.",
            ],
            [
                'title' => 'كيف تختار فكرة مشروع ناجحة قبل أن تكتب سطر كود',
                'author' => 'omar.khaled@example.com',
                'image' => 'https://picsum.photos/id/1015/1200/800',
                'categories' => ['Startups', 'Career'],
                'days_ago' => 16,
                'content' => "أغلب المشاريع اللي بتفشل مش بتفشل في الكود، بتفشل لأن محدش كان محتاجها. السؤال اللي بيوفر عليك شهور هو: مين الشخص اللي هيدفع فلوس وهو بيقول إيه المشكلة اللي بيحلها ده؟\n\nلو الإجابة كانت شركة أو شخص معين تعرفه، يبقى عندك بداية. كلّمه، واسأله عن آخر مرة قابلته فيها المشكلة دي وإيه اللي عمله. لو مالقاش حاجة عملها، يبقى المشكلة مش مؤلمة كفاية.\n\nبعد كده ابنِ أصغر نسخة تحل جزء واحد من المشكلة، حتى لو كانت شيت إكسيل بتعمله بإيدك. أول عشرة عملاء بيدفعوا هيعلموك أكتر من أي خطة عمل من خمسين صفحة.",
            ],
            [
                'title' => 'React Native vs Flutter in 2026: A Practical Comparison',
                'author' => 'youssef.ibrahim@example.com',
                'image' => 'https://picsum.photos/id/160/1200/800',
                'categories' => ['Mobile Apps', 'Programming'],
                'days_ago' => 21,
                'content' => "Both frameworks will ship your app. The choice comes down to your team, your design and how much native code you expect to write.\n\nFlutter gives you a consistent rendering layer, so a screen looks the same on every device. That helps when your design is custom and detailed. The cost is a larger binary and a smaller pool of third party libraries for niche native features.\n\nReact Native leans on the platform, so lists and navigation feel native by default and you reuse your JavaScript knowledge. Debugging across two ecosystems takes more patience.\n\nIf your team already writes TypeScript and the app is mostly forms, lists and network calls, React Native is the shorter road. If you are building a highly custom interface and want pixel control, Flutter is worth the trade. Either way, the first release will be harder than the comparison articles suggest.",
            ],
            [
                'title' => 'أمان تطبيقات الويب: سبع ثغرات شائعة وكيف تتجنبها',
                'author' => 'Auhtor@email.com',
                'image' => 'https://picsum.photos/id/1050/1200/800',
                'categories' => ['Security', 'Programming'],
                'days_ago' => 27,
                'content' => "معظم الاختراقات اللي بتقرا عنها مش عبقرية، هي إهمال في حاجات أساسية. سبع نقاط بتغطي أغلب الحالات: عدم التحقق من المدخلات، الصلاحيات المتفتّحة أكتر من اللازم، تخزين كلمات السر بشكل غلط، وعدم تحديث الحزم.\n\nابدأ بالصلاحيات. كل endpoint لازم يسأل سؤالين: مين المستخدم، وهل مسموح له يعمل ده على العنصر ده تحديداً. التحقق من تسجيل الدخول مش كفاية، لازم تتأكد إن العنصر بتاعه فعلاً.\n\nتاني أهم حاجة هي التحديثات. أي حزمة قديمة في المشروع بتبقى باب مفتوح، والأدوات بتقولك على الأبواب دي مجاناً. خلّي تحديث الحزم مهمة شهرية مش حاجة بتعملها لما يحصل مشكلة.",
            ],
            [
                'title' => 'The Quiet Skills That Make a Senior Developer',
                'author' => 'sara.mostafa@example.com',
                'image' => 'https://picsum.photos/id/1005/1200/800',
                'categories' => ['Career', 'Programming'],
                'days_ago' => 33,
                'content' => "Nobody gets promoted for writing a clever function. The work that compounds is duller: reading a bug report carefully enough to reproduce it, writing the sentence in the ticket that saves a colleague an hour, and knowing when to stop refactoring.\n\nThe strongest engineers I have worked with share one habit. Before starting, they write down what done looks like, in plain language, and they ask the person who asked for the feature whether that is what they meant. Half the wasted sprints I have seen died at that step.\n\nThe second habit is smaller changes. A pull request with one idea is easy to review, easy to revert and easy to explain six months later. That is not caution, it is speed.",
            ],
            [
                'title' => 'كيف تحوّل بياناتك إلى لوحات معلومات مفيدة',
                'author' => 'mariam.adel@example.com',
                'image' => 'https://picsum.photos/id/445/1200/800',
                'categories' => ['Data', 'Technology'],
                'days_ago' => 41,
                'content' => "اللوحة اللي محدش بيفتحها مش مشكلة تصميم، هي مشكلة سؤال. قبل ما تعمل أي chart، اسأل: إيه القرار اللي هيتغير لما حد يشوف الرقم ده؟ لو مفيش قرار، يبقى الرقم مش محتاج يكون على الشاشة.\n\nابدأ بثلاثة أرقام بس: رقم بيعرفك إنت ماشي صح ولا لأ، ورقم بيقولك فين المشكلة، ورقم بيقيس نتيجة التغيير اللي عملته الشهر اللي فات. الباقي تفاصيل بتتفتح عند الطلب.\n\nوبالمناسبة، دقة الأرقام أهم من شكلها. لو الأرقام بتتحدث كل يوم الساعة خمسة، اكتب ده على اللوحة. الثقة في اللوحة بتتبني من تفاصيل صغيرة زي دي.",
            ],
            [
                'title' => 'Building a Design System That Teams Actually Use',
                'author' => 'nour.elsayed@example.com',
                'image' => 'https://picsum.photos/id/48/1200/800',
                'categories' => ['Design', 'Programming'],
                'days_ago' => 48,
                'content' => "Most design systems fail in the same place: they are complete, beautiful, and nobody uses them. The teams that ship keep the opposite priorities - a small set of components that cover the real screens, documented where engineers already look.\n\nStart with the five components every page needs: button, input, card, table and modal. Build them with the states your product actually has - loading, empty, error, disabled - not the happy path only. Those states are where inconsistent interfaces come from.\n\nThen write the page. Not a style guide nobody reads, a page with a live example and the code snippet next to it. If adding a component takes more than a few minutes, teams will copy an old screen instead, and the system quietly dies.",
            ],
        ];

        // Comments are written by Arabic speaking readers, so the names below
        // and the words they say belong together.
        $commentBodies = [
            'جزء الـ validation ده هو اللي وقعت فيه أول مرة، شكرًا على التوضيح.',
            'شرح ممتاز، خصوصًا الجزء بتاع القياس قبل التحسين. وفّر عليّ وقت كبير.',
            'هل فيه نسخة تفصيلية من الكود نقدر نشوفها؟',
            'جربت الخطوات دي على مشروع صغير الأسبوع اللي فات ووفّرت عليّ يومين شغل.',
            'موضوع ممتاز، محتاج جزء تاني عن الاختبارات.',
            'جدول المقارنة ده هو اللي كنت بدور عليه بالظبط.',
            'سؤال: إيه أفضل طريقة أبدأ بيها لو الفريق صغير؟',
            'حفظت المقال عندي، الجزء بتاع حالات التحميل بيتنسى كتير.',
        ];

        $users = User::whereIn('rule_id', [1, 2, 3, 4])->get();
        $readers = User::whereIn('email', [
            'mona.fathy@example.com',
            'ahmed.elshenawy@example.com',
            'yasmin.abdelrahman@example.com',
            'karim.mansour@example.com',
            'heba.selim@example.com',
            'tarek.ezzeldin@example.com',
            'salma.roshdy@example.com',
            'mahmoud.elghandour@example.com',
        ])->get();

        foreach ($articles as $index => $row) {
            $article = Article::create([
                'title' => $row['title'],
                'content' => $row['content'],
                'status' => 'published',
                'author_id' => $authors[$row['author']]->id,
                'image' => $row['image'],
            ]);

            $createdAt = Carbon::now()->subDays($row['days_ago'])->setTime(9 + ($index % 8), 15);
            $article->created_at = $createdAt;
            $article->updated_at = $createdAt;
            $article->save();

            $article->categories()->sync(
                collect($row['categories'])->map(fn ($name) => $categories[$name]->id)->all()
            );

            // Views: more views for the older articles so "most viewed" has variety.
            $viewCount = min($users->count(), 6 + ($index % 5) * 4);
            $article->views()->insert(
                $users->random($viewCount)->map(fn ($user) => [
                    'article_id' => $article->id,
                    'user_id' => $user->id,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ])->all()
            );

            // Ratings between 3 and 5 so the star display is not empty.
            $article->ratings()->insert(
                $users->random(min(5, $users->count()))->map(fn ($user) => [
                    'article_id' => $article->id,
                    'user_id' => $user->id,
                    'rating' => 3 + ($user->id % 3),
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ])->all()
            );

            $article->likes()->insert(
                $users->random(min(4, $users->count()))->map(fn ($user) => [
                    'article_id' => $article->id,
                    'user_id' => $user->id,
                    'type' => 'like',
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ])->all()
            );

            // A signed in reader with an empty wishlist makes the wishlist page
            // look broken in a demo, so give the author account a few saves.
            if ($index < 4) {
                Wishlist::firstOrCreate([
                    'user_id' => $authors['Auhtor@email.com']->id,
                    'article_id' => $article->id,
                ], [
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }

            foreach ($readers->random(3) as $offset => $commenter) {
                $article->comments()->create([
                    'user_id' => $commenter->id,
                    'content' => $commentBodies[($index + $offset) % count($commentBodies)],
                    'created_at' => $createdAt->copy()->addDays(1),
                    'updated_at' => $createdAt->copy()->addDays(1),
                ]);
            }
        }
    }
}
