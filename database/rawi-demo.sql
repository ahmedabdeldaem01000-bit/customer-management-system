-- MariaDB dump 10.19  Distrib 10.11.6-MariaDB, for linux-systemd (x86_64)
--
-- Host: 127.0.0.1    Database: rawi_demo
-- ------------------------------------------------------
-- Server version	10.11.6-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `article_category`
--

DROP TABLE IF EXISTS `article_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `article_category` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint(20) unsigned NOT NULL,
  `category_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `article_category_article_id_category_id_unique` (`article_id`,`category_id`),
  KEY `article_category_category_id_foreign` (`category_id`),
  CONSTRAINT `article_category_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `article_category_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=221 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `article_category`
--

LOCK TABLES `article_category` WRITE;
/*!40000 ALTER TABLE `article_category` DISABLE KEYS */;
INSERT INTO `article_category` (`id`, `article_id`, `category_id`, `created_at`, `updated_at`) VALUES (201,101,10,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(202,101,11,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(203,102,11,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(204,102,12,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(205,103,12,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(206,103,11,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(207,104,13,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(208,104,11,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(209,105,14,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(210,105,17,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(211,106,15,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(212,106,10,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(213,107,16,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(214,107,10,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(215,108,17,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(216,108,10,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(217,109,18,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(218,109,11,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(219,110,12,'2026-12-29 05:07:43','2026-12-29 05:07:43'),
(220,110,10,'2026-12-29 05:07:43','2026-12-29 05:07:43');
/*!40000 ALTER TABLE `article_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `articles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `status` enum('draft','published','unpublished') NOT NULL DEFAULT 'draft',
  `author_id` bigint(20) unsigned NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `articles_author_id_foreign` (`author_id`),
  CONSTRAINT `articles_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=111 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` (`id`, `title`, `content`, `status`, `author_id`, `image`, `created_at`, `updated_at`) VALUES (101,'دليل عملي لبناء أول تطبيق Laravel في أسبوع','أول ما تبدأ في Laravel بتحس إن كل حاجة موجودة، وده بالظبط اللي بيوقّفك: في migrations و seeders و middleware و policies، ومش عارف تبدأ منين. الطريقة اللي بتنجح هي إنك تبني مسار واحد كامل من غير ما تلمس حاجة تانية.\n\nابدأ بجدول واحد بس، وخلّيه هو اللي بيعرّف شكل التطبيق. اعمل migration للـ articles، وبعدها model بعلاقات بسيطة، وبعدها controller بثلاث ميثودز: index و store و show. لما المسار ده يشتغل من أول الطلب لحد العرض، تكون فهمت دورة حياة الريكوست في Laravel أكتر من أي كورس ساعة كاملة.\n\nاليوم الثالث خصّصه للـ validation. أغلب الباجات اللي بتظهر بعد الإطلاق سببها إن فيه input دخل الداتابيز من غير تحقق. استخدم FormRequest وخلّي قواعد التحقق في مكان واحد بدل ما تتكرر في كل controller. بعد كده الـ authorization، وبعدها بس ابدأ تفكر في الشكل والـ CSS.','published',1,'https://picsum.photos/id/0/1200/800','2026-12-27 07:15:00','2026-12-27 07:15:00'),
(102,'How We Cut Our Page Load Time by 60%','The dashboard took eight seconds to become usable. Not to load - to become usable, which is the number that matters. We started with a measurement pass instead of guesses, and the profile was boring: one hero image at 2.4 MB, four web fonts, and a JavaScript bundle that shipped the entire component library to render a table.\n\nWe compressed the image and served it in a modern format with explicit width and height. That alone removed the largest layout shift. We kept two fonts instead of four and loaded them with display swap so text paints immediately.\n\nThe bundle was the interesting part. Splitting the chart library behind a dynamic import cut the initial payload by half, and the page no longer blocked on code most visitors never triggered. Total blocking time dropped from 1.9 seconds to 400 milliseconds on a mid range Android phone.\n\nThe lesson is unglamorous: measure on the device your users actually hold, fix the largest item first, and re-measure. Almost none of our wins came from a new framework.','published',28,'https://picsum.photos/id/180/1200/800','2026-12-24 08:15:00','2026-12-24 08:15:00'),
(103,'تصميم واجهات المستخدم: من الفكرة إلى النموذج الأولي','الفرق بين تصميم حلو وتصميم شغّال إن التاني اتبني على قرارات واضحة. قبل ما تفتح Figma، اكتب في سطر واحد مين المستخدم وإيه المهمة اللي جاي يعملها. لو مش قادر تكتبها في سطر، المشكلة في الفكرة مش في التصميم.\n\nبعد كده ارسم بالورقة والقلم خمس نسخ سريعة للشاشة. الرسم اليدوي بيخليك تجرب ترتيب العناصر قبل ما تتعلق بتفاصيل الألوان. لما توصل لنسخة ترتيبها منطقي، انقلها للنموذج الأولي.\n\nفي النموذج، ابدأ بالشبكة والمسافات قبل الخطوط والألوان. المسافات المتسقة بتخلي الشكل منظم حتى لو الألوان عادية، والعكس مش صحيح. جرّب الشاشة على مقاس موبايل حقيقي من أول يوم، مش في الآخر.','published',30,'https://picsum.photos/id/366/1200/800','2026-12-20 09:15:00','2026-12-20 09:15:00'),
(104,'What Actually Changed in Modern AI Models This Year','Most of the public conversation about AI this year was about benchmarks. The more useful shift was quieter: models got better at following a long set of instructions without losing the middle of it, and cheaper to run for the same quality.\n\nThat second part changes products more than the first. When a request costs a tenth of what it did, features that were too expensive to ship become ordinary: summarising every support ticket, tagging every document, drafting a reply before a human reads the message.\n\nThe teams getting value are not the ones with the cleverest prompt. They are the ones who measured a baseline, defined what a good answer looks like, and built a review step so a wrong answer is caught before it reaches a customer. Everything else is a demo.','published',29,'https://picsum.photos/id/201/1200/800','2026-12-17 10:15:00','2026-12-17 10:15:00'),
(105,'كيف تختار فكرة مشروع ناجحة قبل أن تكتب سطر كود','أغلب المشاريع اللي بتفشل مش بتفشل في الكود، بتفشل لأن محدش كان محتاجها. السؤال اللي بيوفر عليك شهور هو: مين الشخص اللي هيدفع فلوس وهو بيقول إيه المشكلة اللي بيحلها ده؟\n\nلو الإجابة كانت شركة أو شخص معين تعرفه، يبقى عندك بداية. كلّمه، واسأله عن آخر مرة قابلته فيها المشكلة دي وإيه اللي عمله. لو مالقاش حاجة عملها، يبقى المشكلة مش مؤلمة كفاية.\n\nبعد كده ابنِ أصغر نسخة تحل جزء واحد من المشكلة، حتى لو كانت شيت إكسيل بتعمله بإيدك. أول عشرة عملاء بيدفعوا هيعلموك أكتر من أي خطة عمل من خمسين صفحة.','published',29,'https://picsum.photos/id/1015/1200/800','2026-12-13 11:15:00','2026-12-13 11:15:00'),
(106,'React Native vs Flutter in 2026: A Practical Comparison','Both frameworks will ship your app. The choice comes down to your team, your design and how much native code you expect to write.\n\nFlutter gives you a consistent rendering layer, so a screen looks the same on every device. That helps when your design is custom and detailed. The cost is a larger binary and a smaller pool of third party libraries for niche native features.\n\nReact Native leans on the platform, so lists and navigation feel native by default and you reuse your JavaScript knowledge. Debugging across two ecosystems takes more patience.\n\nIf your team already writes TypeScript and the app is mostly forms, lists and network calls, React Native is the shorter road. If you are building a highly custom interface and want pixel control, Flutter is worth the trade. Either way, the first release will be harder than the comparison articles suggest.','published',31,'https://picsum.photos/id/160/1200/800','2026-12-08 12:15:00','2026-12-08 12:15:00'),
(107,'أمان تطبيقات الويب: سبع ثغرات شائعة وكيف تتجنبها','معظم الاختراقات اللي بتقرا عنها مش عبقرية، هي إهمال في حاجات أساسية. سبع نقاط بتغطي أغلب الحالات: عدم التحقق من المدخلات، الصلاحيات المتفتّحة أكتر من اللازم، تخزين كلمات السر بشكل غلط، وعدم تحديث الحزم.\n\nابدأ بالصلاحيات. كل endpoint لازم يسأل سؤالين: مين المستخدم، وهل مسموح له يعمل ده على العنصر ده تحديداً. التحقق من تسجيل الدخول مش كفاية، لازم تتأكد إن العنصر بتاعه فعلاً.\n\nتاني أهم حاجة هي التحديثات. أي حزمة قديمة في المشروع بتبقى باب مفتوح، والأدوات بتقولك على الأبواب دي مجاناً. خلّي تحديث الحزم مهمة شهرية مش حاجة بتعملها لما يحصل مشكلة.','published',1,'https://picsum.photos/id/1050/1200/800','2026-12-02 13:15:00','2026-12-02 13:15:00'),
(108,'The Quiet Skills That Make a Senior Developer','Nobody gets promoted for writing a clever function. The work that compounds is duller: reading a bug report carefully enough to reproduce it, writing the sentence in the ticket that saves a colleague an hour, and knowing when to stop refactoring.\n\nThe strongest engineers I have worked with share one habit. Before starting, they write down what done looks like, in plain language, and they ask the person who asked for the feature whether that is what they meant. Half the wasted sprints I have seen died at that step.\n\nThe second habit is smaller changes. A pull request with one idea is easy to review, easy to revert and easy to explain six months later. That is not caution, it is speed.','published',28,'https://picsum.photos/id/1005/1200/800','2026-11-26 14:15:00','2026-11-26 14:15:00'),
(109,'كيف تحوّل بياناتك إلى لوحات معلومات مفيدة','اللوحة اللي محدش بيفتحها مش مشكلة تصميم، هي مشكلة سؤال. قبل ما تعمل أي chart، اسأل: إيه القرار اللي هيتغير لما حد يشوف الرقم ده؟ لو مفيش قرار، يبقى الرقم مش محتاج يكون على الشاشة.\n\nابدأ بثلاثة أرقام بس: رقم بيعرفك إنت ماشي صح ولا لأ، ورقم بيقولك فين المشكلة، ورقم بيقيس نتيجة التغيير اللي عملته الشهر اللي فات. الباقي تفاصيل بتتفتح عند الطلب.\n\nوبالمناسبة، دقة الأرقام أهم من شكلها. لو الأرقام بتتحدث كل يوم الساعة خمسة، اكتب ده على اللوحة. الثقة في اللوحة بتتبني من تفاصيل صغيرة زي دي.','published',32,'https://picsum.photos/id/445/1200/800','2026-11-18 07:15:00','2026-11-18 07:15:00'),
(110,'Building a Design System That Teams Actually Use','Most design systems fail in the same place: they are complete, beautiful, and nobody uses them. The teams that ship keep the opposite priorities - a small set of components that cover the real screens, documented where engineers already look.\n\nStart with the five components every page needs: button, input, card, table and modal. Build them with the states your product actually has - loading, empty, error, disabled - not the happy path only. Those states are where inconsistent interfaces come from.\n\nThen write the page. Not a style guide nobody reads, a page with a live example and the code snippet next to it. If adding a component takes more than a few minutes, teams will copy an old screen instead, and the system quietly dies.','published',30,'https://picsum.photos/id/48/1200/800','2026-11-11 08:15:00','2026-11-11 08:15:00');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` (`id`, `name`, `description`, `image`, `created_at`, `updated_at`) VALUES (10,'Programming','Laravel, PHP and the craft of writing code that other people can read.','https://picsum.photos/id/0/1200/800','2026-12-29 05:07:41','2026-12-29 05:07:41'),
(11,'Technology','Tools, platforms and the engineering behind products people use every day.','https://picsum.photos/id/180/1200/800','2026-12-29 05:07:41','2026-12-29 05:07:41'),
(12,'Design','Interface design, typography and the decisions behind a clean screen.','https://picsum.photos/id/366/1200/800','2026-12-29 05:07:41','2026-12-29 05:07:41'),
(13,'Artificial Intelligence','Models, prompts and what actually works outside a demo.','https://picsum.photos/id/201/1200/800','2026-12-29 05:07:41','2026-12-29 05:07:41'),
(14,'Startups','Ideas, pricing, hiring and the first hundred customers.','https://picsum.photos/id/1015/1200/800','2026-12-29 05:07:41','2026-12-29 05:07:41'),
(15,'Mobile Apps','iOS, Android, Flutter and building for a small screen first.','https://picsum.photos/id/160/1200/800','2026-12-29 05:07:41','2026-12-29 05:07:41'),
(16,'Security','Keeping user data safe without making the product painful to use.','https://picsum.photos/id/1050/1200/800','2026-12-29 05:07:41','2026-12-29 05:07:41'),
(17,'Career','Growth, interviews and the habits that compound over years.','https://picsum.photos/id/1005/1200/800','2026-12-29 05:07:41','2026-12-29 05:07:41'),
(18,'Data','Analytics, dashboards and reporting that people trust.','https://picsum.photos/id/445/1200/800','2026-12-29 05:07:41','2026-12-29 05:07:41');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `comments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `comments_article_id_foreign` (`article_id`),
  KEY `comments_user_id_foreign` (`user_id`),
  CONSTRAINT `comments_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=531 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comments`
--

LOCK TABLES `comments` WRITE;
/*!40000 ALTER TABLE `comments` DISABLE KEYS */;
INSERT INTO `comments` (`id`, `article_id`, `user_id`, `content`, `created_at`, `updated_at`) VALUES (501,101,36,'جزء الـ validation ده هو اللي وقعت فيه أول مرة، شكرًا على التوضيح.','2026-12-28 07:15:00','2026-12-28 07:15:00'),
(502,101,40,'شرح ممتاز، خصوصًا الجزء بتاع القياس قبل التحسين. وفّر عليّ وقت كبير.','2026-12-28 07:15:00','2026-12-28 07:15:00'),
(503,101,39,'هل فيه نسخة تفصيلية من الكود نقدر نشوفها؟','2026-12-28 07:15:00','2026-12-28 07:15:00'),
(504,102,36,'شرح ممتاز، خصوصًا الجزء بتاع القياس قبل التحسين. وفّر عليّ وقت كبير.','2026-12-25 08:15:00','2026-12-25 08:15:00'),
(505,102,40,'هل فيه نسخة تفصيلية من الكود نقدر نشوفها؟','2026-12-25 08:15:00','2026-12-25 08:15:00'),
(506,102,38,'جربت الخطوات دي على مشروع صغير الأسبوع اللي فات ووفّرت عليّ يومين شغل.','2026-12-25 08:15:00','2026-12-25 08:15:00'),
(507,103,34,'هل فيه نسخة تفصيلية من الكود نقدر نشوفها؟','2026-12-21 09:15:00','2026-12-21 09:15:00'),
(508,103,33,'جربت الخطوات دي على مشروع صغير الأسبوع اللي فات ووفّرت عليّ يومين شغل.','2026-12-21 09:15:00','2026-12-21 09:15:00'),
(509,103,35,'موضوع ممتاز، محتاج جزء تاني عن الاختبارات.','2026-12-21 09:15:00','2026-12-21 09:15:00'),
(510,104,34,'جربت الخطوات دي على مشروع صغير الأسبوع اللي فات ووفّرت عليّ يومين شغل.','2026-12-18 10:15:00','2026-12-18 10:15:00'),
(511,104,36,'موضوع ممتاز، محتاج جزء تاني عن الاختبارات.','2026-12-18 10:15:00','2026-12-18 10:15:00'),
(512,104,38,'جدول المقارنة ده هو اللي كنت بدور عليه بالظبط.','2026-12-18 10:15:00','2026-12-18 10:15:00'),
(513,105,34,'موضوع ممتاز، محتاج جزء تاني عن الاختبارات.','2026-12-14 11:15:00','2026-12-14 11:15:00'),
(514,105,40,'جدول المقارنة ده هو اللي كنت بدور عليه بالظبط.','2026-12-14 11:15:00','2026-12-14 11:15:00'),
(515,105,38,'سؤال: إيه أفضل طريقة أبدأ بيها لو الفريق صغير؟','2026-12-14 11:15:00','2026-12-14 11:15:00'),
(516,106,34,'جدول المقارنة ده هو اللي كنت بدور عليه بالظبط.','2026-12-09 12:15:00','2026-12-09 12:15:00'),
(517,106,40,'سؤال: إيه أفضل طريقة أبدأ بيها لو الفريق صغير؟','2026-12-09 12:15:00','2026-12-09 12:15:00'),
(518,106,33,'حفظت المقال عندي، الجزء بتاع حالات التحميل بيتنسى كتير.','2026-12-09 12:15:00','2026-12-09 12:15:00'),
(519,107,37,'سؤال: إيه أفضل طريقة أبدأ بيها لو الفريق صغير؟','2026-12-03 13:15:00','2026-12-03 13:15:00'),
(520,107,33,'حفظت المقال عندي، الجزء بتاع حالات التحميل بيتنسى كتير.','2026-12-03 13:15:00','2026-12-03 13:15:00'),
(521,107,35,'جزء الـ validation ده هو اللي وقعت فيه أول مرة، شكرًا على التوضيح.','2026-12-03 13:15:00','2026-12-03 13:15:00'),
(522,108,34,'حفظت المقال عندي، الجزء بتاع حالات التحميل بيتنسى كتير.','2026-11-27 14:15:00','2026-11-27 14:15:00'),
(523,108,37,'جزء الـ validation ده هو اللي وقعت فيه أول مرة، شكرًا على التوضيح.','2026-11-27 14:15:00','2026-11-27 14:15:00'),
(524,108,39,'شرح ممتاز، خصوصًا الجزء بتاع القياس قبل التحسين. وفّر عليّ وقت كبير.','2026-11-27 14:15:00','2026-11-27 14:15:00'),
(525,109,36,'جزء الـ validation ده هو اللي وقعت فيه أول مرة، شكرًا على التوضيح.','2026-11-19 07:15:00','2026-11-19 07:15:00'),
(526,109,33,'شرح ممتاز، خصوصًا الجزء بتاع القياس قبل التحسين. وفّر عليّ وقت كبير.','2026-11-19 07:15:00','2026-11-19 07:15:00'),
(527,109,39,'هل فيه نسخة تفصيلية من الكود نقدر نشوفها؟','2026-11-19 07:15:00','2026-11-19 07:15:00'),
(528,110,39,'شرح ممتاز، خصوصًا الجزء بتاع القياس قبل التحسين. وفّر عليّ وقت كبير.','2026-11-12 08:15:00','2026-11-12 08:15:00'),
(529,110,38,'هل فيه نسخة تفصيلية من الكود نقدر نشوفها؟','2026-11-12 08:15:00','2026-11-12 08:15:00'),
(530,110,35,'جربت الخطوات دي على مشروع صغير الأسبوع اللي فات ووفّرت عليّ يومين شغل.','2026-11-12 08:15:00','2026-11-12 08:15:00');
/*!40000 ALTER TABLE `comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contacts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `subject`, `message`, `created_at`, `updated_at`) VALUES (1,'هشام فؤاد','hisham.fouad@example.com','01001234567','سؤال عن رفع الصور','مساء الخير، عندي سؤال بسيط: أقصى حجم للصورة الواحدة في المقال قد إيه؟ وهل بيتم ضغطها أوتوماتيك ولا لأ؟','2026-12-29 00:07:43','2026-12-29 00:07:43'),
(2,'Dina Kamal','dina.kamal@example.com','01122334455','Adding a second editor','We are three editors and one admin. Can I create separate accounts for the other two with the same publishing rights?','2026-12-28 03:07:43','2026-12-28 03:07:43'),
(3,'مصطفى الشريف','mostafa.sherif@example.com','01233445566','طلب عرض سعر','محتاج أعرف تكلفة تركيب النظام على سيرفر خاص بينا، وكام مدة التنفيذ تقريبًا. شكرًا.','2026-12-27 02:07:43','2026-12-27 02:07:43'),
(4,'Rania Adel','rania.adel@example.com','01099887766','Arabic search','Does the search handle Arabic words with different forms, or is it an exact match only? Trying it on the demo returned a few results I did not expect.','2026-12-26 04:07:43','2026-12-26 04:07:43');
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `likes`
--

DROP TABLE IF EXISTS `likes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `likes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `type` enum('like','dislike') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `likes_article_id_foreign` (`article_id`),
  KEY `likes_user_id_foreign` (`user_id`),
  CONSTRAINT `likes_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `likes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `likes`
--

LOCK TABLES `likes` WRITE;
/*!40000 ALTER TABLE `likes` DISABLE KEYS */;
INSERT INTO `likes` (`id`, `article_id`, `user_id`, `type`, `created_at`, `updated_at`) VALUES (1,101,8,'like','2026-12-27 07:15:00','2026-12-27 07:15:00'),
(2,101,18,'like','2026-12-27 07:15:00','2026-12-27 07:15:00'),
(3,101,26,'like','2026-12-27 07:15:00','2026-12-27 07:15:00'),
(4,101,39,'like','2026-12-27 07:15:00','2026-12-27 07:15:00'),
(5,102,10,'like','2026-12-24 08:15:00','2026-12-24 08:15:00'),
(6,102,18,'like','2026-12-24 08:15:00','2026-12-24 08:15:00'),
(7,102,33,'like','2026-12-24 08:15:00','2026-12-24 08:15:00'),
(8,102,35,'like','2026-12-24 08:15:00','2026-12-24 08:15:00'),
(9,103,1,'like','2026-12-20 09:15:00','2026-12-20 09:15:00'),
(10,103,4,'like','2026-12-20 09:15:00','2026-12-20 09:15:00'),
(11,103,6,'like','2026-12-20 09:15:00','2026-12-20 09:15:00'),
(12,103,17,'like','2026-12-20 09:15:00','2026-12-20 09:15:00'),
(13,104,2,'like','2026-12-17 10:15:00','2026-12-17 10:15:00'),
(14,104,16,'like','2026-12-17 10:15:00','2026-12-17 10:15:00'),
(15,104,21,'like','2026-12-17 10:15:00','2026-12-17 10:15:00'),
(16,104,39,'like','2026-12-17 10:15:00','2026-12-17 10:15:00'),
(17,105,19,'like','2026-12-13 11:15:00','2026-12-13 11:15:00'),
(18,105,26,'like','2026-12-13 11:15:00','2026-12-13 11:15:00'),
(19,105,30,'like','2026-12-13 11:15:00','2026-12-13 11:15:00'),
(20,105,40,'like','2026-12-13 11:15:00','2026-12-13 11:15:00'),
(21,106,1,'like','2026-12-08 12:15:00','2026-12-08 12:15:00'),
(22,106,7,'like','2026-12-08 12:15:00','2026-12-08 12:15:00'),
(23,106,11,'like','2026-12-08 12:15:00','2026-12-08 12:15:00'),
(24,106,14,'like','2026-12-08 12:15:00','2026-12-08 12:15:00'),
(25,107,7,'like','2026-12-02 13:15:00','2026-12-02 13:15:00'),
(26,107,25,'like','2026-12-02 13:15:00','2026-12-02 13:15:00'),
(27,107,28,'like','2026-12-02 13:15:00','2026-12-02 13:15:00'),
(28,107,37,'like','2026-12-02 13:15:00','2026-12-02 13:15:00'),
(29,108,8,'like','2026-11-26 14:15:00','2026-11-26 14:15:00'),
(30,108,16,'like','2026-11-26 14:15:00','2026-11-26 14:15:00'),
(31,108,33,'like','2026-11-26 14:15:00','2026-11-26 14:15:00'),
(32,108,40,'like','2026-11-26 14:15:00','2026-11-26 14:15:00'),
(33,109,16,'like','2026-11-18 07:15:00','2026-11-18 07:15:00'),
(34,109,17,'like','2026-11-18 07:15:00','2026-11-18 07:15:00'),
(35,109,27,'like','2026-11-18 07:15:00','2026-11-18 07:15:00'),
(36,109,31,'like','2026-11-18 07:15:00','2026-11-18 07:15:00'),
(37,110,2,'like','2026-11-11 08:15:00','2026-11-11 08:15:00'),
(38,110,11,'like','2026-11-11 08:15:00','2026-11-11 08:15:00'),
(39,110,22,'like','2026-11-11 08:15:00','2026-11-11 08:15:00'),
(40,110,24,'like','2026-11-11 08:15:00','2026-11-11 08:15:00');
/*!40000 ALTER TABLE `likes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2014_10_12_100000_create_password_reset_tokens_table',1),
(2,'2019_08_19_000000_create_failed_jobs_table',1),
(3,'2019_12_14_000001_create_personal_access_tokens_table',1),
(4,'2024_11_05_055230_create_rules_table',1),
(5,'2024_11_05_055416_create_users_table',1),
(6,'2024_11_05_061800_create_categories_table',1),
(7,'2024_11_05_063828_create_articles_table',1),
(8,'2024_11_05_064317_create_contacts_table',1),
(9,'2024_11_05_071140_create_comments_table',1),
(10,'2024_11_22_114534_create_settings_table',1),
(11,'2024_12_06_162501_create_ratings_table',1),
(12,'2024_12_07_041247_create_likes_table',1),
(13,'2024_12_07_063051_create_wishlists_table',1),
(14,'2024_12_13_205845_create_article_category_table',1),
(15,'2024_12_14_162702_create_views_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ratings`
--

DROP TABLE IF EXISTS `ratings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ratings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `rating` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `ratings_article_id_foreign` (`article_id`),
  KEY `ratings_user_id_foreign` (`user_id`),
  CONSTRAINT `ratings_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ratings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ratings`
--

LOCK TABLES `ratings` WRITE;
/*!40000 ALTER TABLE `ratings` DISABLE KEYS */;
INSERT INTO `ratings` (`id`, `article_id`, `user_id`, `rating`, `created_at`, `updated_at`) VALUES (1,101,1,4,'2026-12-27 07:15:00','2026-12-27 07:15:00'),
(2,101,4,4,'2026-12-27 07:15:00','2026-12-27 07:15:00'),
(3,101,29,5,'2026-12-27 07:15:00','2026-12-27 07:15:00'),
(4,101,33,3,'2026-12-27 07:15:00','2026-12-27 07:15:00'),
(5,101,37,4,'2026-12-27 07:15:00','2026-12-27 07:15:00'),
(6,102,1,4,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(7,102,2,5,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(8,102,17,5,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(9,102,32,5,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(10,102,40,4,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(11,103,2,5,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(12,103,13,4,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(13,103,15,3,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(14,103,24,3,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(15,103,28,4,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(16,104,3,3,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(17,104,6,3,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(18,104,16,4,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(19,104,28,4,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(20,104,34,4,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(21,105,2,5,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(22,105,23,5,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(23,105,26,5,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(24,105,36,3,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(25,105,38,5,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(26,106,3,3,'2026-12-08 12:15:00','2026-12-08 12:15:00'),
(27,106,17,5,'2026-12-08 12:15:00','2026-12-08 12:15:00'),
(28,106,24,3,'2026-12-08 12:15:00','2026-12-08 12:15:00'),
(29,106,25,4,'2026-12-08 12:15:00','2026-12-08 12:15:00'),
(30,106,34,4,'2026-12-08 12:15:00','2026-12-08 12:15:00'),
(31,107,12,3,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(32,107,15,3,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(33,107,30,3,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(34,107,31,4,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(35,107,39,3,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(36,108,8,5,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(37,108,11,5,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(38,108,17,5,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(39,108,23,5,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(40,108,33,3,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(41,109,8,5,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(42,109,16,4,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(43,109,17,5,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(44,109,19,4,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(45,109,33,3,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(46,110,2,5,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(47,110,23,5,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(48,110,25,4,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(49,110,31,4,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(50,110,39,3,'2026-11-11 08:15:00','2026-11-11 08:15:00');
/*!40000 ALTER TABLE `ratings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rules`
--

DROP TABLE IF EXISTS `rules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `rules_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rules`
--

LOCK TABLES `rules` WRITE;
/*!40000 ALTER TABLE `rules` DISABLE KEYS */;
INSERT INTO `rules` (`id`, `name`, `created_at`, `updated_at`) VALUES (1,'user','2026-12-29 07:07:39','2026-12-29 07:07:39'),
(2,'author','2026-12-29 07:07:39','2026-12-29 07:07:39'),
(3,'admin','2026-12-29 07:07:39','2026-12-29 07:07:39'),
(4,'manager','2026-12-29 07:07:39','2026-12-29 07:07:39');
/*!40000 ALTER TABLE `rules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (1,'name','CMS','2026-12-29 07:07:40','2026-12-29 07:07:40'),
(2,'email','hhazm6745@gmail.com','2026-12-29 07:07:40','2026-12-29 07:07:40'),
(3,'default_language','en','2026-12-29 07:07:40','2026-12-29 07:07:40'),
(4,'maintenance_mode','false','2026-12-29 07:07:40','2026-12-29 07:07:40');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `rule_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_phone_unique` (`phone`),
  KEY `users_rule_id_foreign` (`rule_id`),
  CONSTRAINT `users_rule_id_foreign` FOREIGN KEY (`rule_id`) REFERENCES `rules` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `image`, `description`, `rule_id`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES (1,'Ahmed Abdeldayem','Auhtor@email.com','01155991724','https://i.pravatar.cc/150?img=12','Backend developer, writes about Laravel, databases and shipping software that stays up.',2,'2026-12-29 05:07:40','$2y$12$qoJuQHNX2tG.97AD9FycrurZLLKVfVduHJuksFZ7kolohIqw47yrW',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:40'),
(2,'Hazem Hatem','hhazm6745@gmail.com','01092492013',NULL,'Asperiores aperiam tenetur provident. Ut nesciunt sequi expedita nihil animi sapiente facere.',4,'2026-12-29 05:07:39','$2y$12$zQ8nz4XSvy6h5bxWpYPhz.zTA14VlIsIv3r5k3R.zwpQR6zLxscbC',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(3,'Kyleigh Haley','bergstrom.shayna@example.org',NULL,NULL,'Et voluptatem non perferendis. Consequatur officia culpa asperiores iure debitis. Iure provident et libero expedita dolorem commodi. Nobis porro quaerat quam perspiciatis corrupti fuga consectetur.',1,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(4,'Blaze Flatley','goldner.jocelyn@example.org',NULL,NULL,'Est laborum ut dolorum velit et. Cum dolorem unde tenetur ipsa. Illum est qui modi nihil. Architecto ducimus sed qui expedita impedit quis.',1,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(5,'Toni Tremblay','ybalistreri@example.com',NULL,NULL,'Doloribus quod molestias numquam quo temporibus fugit. Et aliquam voluptatem soluta.',1,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(6,'Devonte Collier','shannon.kulas@example.net',NULL,NULL,'Quam et similique quo sed. Sunt illo ea et vitae.',1,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(7,'Nikolas King PhD','luz.bernhard@example.org',NULL,NULL,'Laborum et quia nisi dolorum sit ut hic. Sit cupiditate laborum et quaerat unde possimus. Incidunt aut harum ut rem a perferendis qui.',1,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(8,'Catherine Hayes','angie.turcotte@example.net',NULL,NULL,'Molestiae voluptas architecto minus vel dolores qui modi. Pariatur illo sint suscipit illo id. Qui perspiciatis cupiditate amet expedita corrupti.',1,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(9,'Ms. Elena Davis','letha.kshlerin@example.org',NULL,NULL,'Rem ut aliquam minus alias exercitationem sed et eveniet. Consequuntur cupiditate hic a iste.',1,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(10,'Lilyan Goodwin','skoss@example.com',NULL,NULL,'Explicabo ipsum aut consequatur aut. Exercitationem deleniti in corrupti.',1,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(11,'Sincere Heathcote','frank.reilly@example.net',NULL,NULL,'Quia cupiditate quod dolores nulla et. Dolor et aut assumenda occaecati id omnis. Quasi voluptas soluta maxime exercitationem necessitatibus non perferendis.',1,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(12,'Ms. Clementine Langosh Sr.','oreynolds@example.net',NULL,NULL,'In ducimus voluptates at doloribus aperiam consequatur cum. Dolorem voluptas maiores voluptatibus. Sunt iusto assumenda dolorum reiciendis. Facilis velit aut ut dolor earum quo occaecati.',1,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(13,'Alexane McKenzie','hintz.eduardo@example.org',NULL,NULL,'Est veritatis aliquam et nostrum fugit ab et. Omnis voluptatibus non omnis qui occaecati aspernatur nemo. Quas excepturi sint modi impedit natus. Cumque ut occaecati qui error possimus rerum tempora.',3,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(14,'Prof. Gene O\'Keefe','annabel34@example.net',NULL,NULL,'Accusantium qui omnis odio non. Explicabo dicta exercitationem quia inventore et. Esse quia ut ipsum sit. Et voluptatem minus et dolor.',3,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(15,'Carmela Sipes Jr.','reyna.cassin@example.org',NULL,NULL,'Modi nisi ea ut inventore eligendi voluptatum. Officia commodi ratione molestiae rerum. Dolorem possimus non doloribus harum facilis.',3,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(16,'Sage Daugherty','jaeden.fritsch@example.org',NULL,NULL,'Iusto excepturi quisquam a id consectetur labore. Quae maiores assumenda cumque. Ut ex vero est voluptatem dolore velit. Ipsum sit et rerum itaque autem quos.',3,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(17,'Grayce Cruickshank','lottie.kassulke@example.org',NULL,NULL,'Dolorem earum in maiores autem voluptate dignissimos. Eaque error a corporis iusto et. Exercitationem corrupti nesciunt enim sunt.',3,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(18,'Jessika Labadie','fanny17@example.org',NULL,NULL,'Explicabo soluta et tempora rerum maiores aspernatur. Nobis explicabo deleniti quia voluptate soluta et quis. Ut magni atque eligendi aperiam.',2,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(19,'Willa Greenfelder I','bpfannerstill@example.org',NULL,NULL,'Molestias ut quis fugit omnis et occaecati. Eaque modi eaque id est recusandae nihil aperiam. Et et nihil blanditiis dolorem nihil id. Repudiandae reprehenderit est quo nobis.',2,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(20,'Sherman Daniel','vonrueden.antoinette@example.com',NULL,NULL,'Temporibus consequuntur voluptatem sequi earum omnis distinctio atque. Blanditiis consequatur est sunt est ex asperiores sed molestiae. Ut rerum aperiam expedita quos incidunt nihil porro dicta.',2,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(21,'Lesly Cartwright','oheaney@example.org',NULL,NULL,'Tempore sint saepe natus quibusdam non aut. Veritatis culpa ipsam in reiciendis qui hic qui. Asperiores consectetur explicabo sint ipsam velit.',2,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(22,'Clair Langworth','danika.moore@example.com',NULL,NULL,'Minus iure quia at et suscipit quibusdam animi. Dolore tenetur dolorum distinctio quae. Vitae quia provident sed sit corrupti. Et vel expedita saepe facere modi necessitatibus ut.',2,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(23,'Dr. Stephany Nitzsche I','ulises.von@example.net',NULL,NULL,'Alias vel ipsam soluta. Accusantium debitis ipsum magni officia. Rerum illum eius totam repudiandae nam nemo culpa. Officia quam perferendis est repellendus tempore quo dolorem.',2,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(24,'Delilah Rippin Sr.','gondricka@example.org',NULL,NULL,'Deserunt sit enim doloremque quo. A dolores architecto vel quia minima atque eum. Assumenda est recusandae et voluptas quasi est.',2,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(25,'Curtis Durgan DDS','kaltenwerth@example.org',NULL,NULL,'Voluptatem quia nulla ipsum repellat voluptas nam earum. Modi dolores nobis minima nulla perferendis nisi. At doloremque deserunt porro quibusdam quidem. Qui sit numquam enim eos quo aut quia.',2,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(26,'Mr. Louisa Roberts','ervin96@example.com',NULL,NULL,'Voluptas nobis enim accusamus dolor. Ipsam et labore et esse corrupti inventore et. Quis autem incidunt impedit commodi quia ut deleniti maxime.',2,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(27,'Alexane Parisian','jan.gleason@example.com',NULL,NULL,'Nobis cupiditate et fugit nostrum dolore. Possimus voluptatem voluptate non et repellendus aperiam ea. Cum repudiandae et odit explicabo earum commodi.',2,'2026-12-29 05:07:39','$2y$12$oM.q8oD/D/w1tEZu9EGcHuiXqjp8lmhRL0BdsVUAeiVx0u.qMCVq2',NULL,'2026-12-29 05:07:39','2026-12-29 05:07:39'),
(28,'Sara Mostafa','sara.mostafa@example.com',NULL,'https://i.pravatar.cc/150?img=47','Frontend engineer. Design systems, accessibility and the small details that make a page feel fast.',2,'2026-12-29 05:07:40','$2y$12$sXtwkCB7U.bSVlMOUt81ZOkALFGw5/dWHRQ.WzG7VneJRnd80M4zG',NULL,'2026-12-29 05:07:40','2026-12-29 05:07:40'),
(29,'Omar Khaled','omar.khaled@example.com',NULL,'https://i.pravatar.cc/150?img=33','Product manager turned writer. Covers startups, pricing and building the right thing first.',2,'2026-12-29 05:07:40','$2y$12$pVxpFGk5iCRVHOChW4lZ.eqAXYiBj0ppBPCDVskzs4ywkPrOd4ioO',NULL,'2026-12-29 05:07:40','2026-12-29 05:07:40'),
(30,'Nour El-Sayed','nour.elsayed@example.com',NULL,'https://i.pravatar.cc/150?img=5','UI designer in Cairo. Writes about typography, layout and interface research.',2,'2026-12-29 05:07:41','$2y$12$8mbVC/D0klaHMJhiNvIrleBOreY/N03qC2IFUreZhllpsOYKieTjS',NULL,'2026-12-29 05:07:41','2026-12-29 05:07:41'),
(31,'Youssef Ibrahim','youssef.ibrahim@example.com',NULL,'https://i.pravatar.cc/150?img=20','Mobile developer. Flutter and native Android, performance and offline first apps.',2,'2026-12-29 05:07:41','$2y$12$jWLsLfHjN3O/jifpj8DvH.R.Elg7LZwisgXnw581erWGH.HWWia5q',NULL,'2026-12-29 05:07:41','2026-12-29 05:07:41'),
(32,'Mariam Adel','mariam.adel@example.com',NULL,'https://i.pravatar.cc/150?img=60','Data analyst. Turns messy spreadsheets into dashboards people actually open.',2,'2026-12-29 05:07:41','$2y$12$azi93raZmQfAPNHcptJtw.AzCgHSf573zfYQY8l3vk7XCe8KRRuH2',NULL,'2026-12-29 05:07:41','2026-12-29 05:07:41'),
(33,'منى فتحي','mona.fathy@example.com',NULL,'https://i.pravatar.cc/160?u=cbb0b6d3f317ccd6be92e1d091aa9d89',NULL,1,NULL,'$2y$12$bHqg373Aa7jjwcXfCwiwJerzbEfDCc5nRm26iWaxUtMytwtNqGlhu',NULL,'2026-12-29 05:07:41','2026-12-29 05:07:41'),
(34,'أحمد الشناوي','ahmed.elshenawy@example.com',NULL,'https://i.pravatar.cc/160?u=1d09a88022e98cc94370037e27e54636',NULL,1,NULL,'$2y$12$5LDBcV8xMy816WzAeEKM7u5NHwXz6sCnWox7QUb21xAS33Bn9ldse',NULL,'2026-12-29 05:07:41','2026-12-29 05:07:41'),
(35,'ياسمين عبد الله','yasmin.abdelrahman@example.com',NULL,'https://i.pravatar.cc/160?u=0f10c618a5bd29a04278c6f98791c199',NULL,1,NULL,'$2y$12$Fyyp3HAkJSiALhPh.FjGweOeAflCkACsQ8DObb.usF6Vbzt0gWi2O',NULL,'2026-12-29 05:07:42','2026-12-29 05:07:42'),
(36,'كريم منصور','karim.mansour@example.com',NULL,'https://i.pravatar.cc/160?u=fb2c6e1a44ce8184329632163eba59c0',NULL,1,NULL,'$2y$12$MGJAK3yO1DVEt16r4x/2t.GBmK6oGKTFAcJM5PodPLSWA/9KTkxje',NULL,'2026-12-29 05:07:42','2026-12-29 05:07:42'),
(37,'هبة سليم','heba.selim@example.com',NULL,'https://i.pravatar.cc/160?u=19ba60afdd215e8f70552ba82899d9c3',NULL,1,NULL,'$2y$12$HYqPdhyKfjDGuITdPa9sAepTP8rV.yydoLPxy0HWe45ED4okofKQ2',NULL,'2026-12-29 05:07:42','2026-12-29 05:07:42'),
(38,'طارق عز الدين','tarek.ezzeldin@example.com',NULL,'https://i.pravatar.cc/160?u=fc97cf67760710c067c428fbe638bd72',NULL,1,NULL,'$2y$12$prm15BHHU8wkXaiQCIBMP..tP9JP8yy3HQatDwiLaIDF1ebpy3N1y',NULL,'2026-12-29 05:07:42','2026-12-29 05:07:42'),
(39,'سلمى رشدي','salma.roshdy@example.com',NULL,'https://i.pravatar.cc/160?u=161ecd63735665a19eea799568183ff1',NULL,1,NULL,'$2y$12$K8LbEy5YUkZ.gb.OizUY6OH42R4K2kc8XMhfhSyxsA7qrTKuC2JNu',NULL,'2026-12-29 05:07:42','2026-12-29 05:07:42'),
(40,'محمود الغندور','mahmoud.elghandour@example.com',NULL,'https://i.pravatar.cc/160?u=9d913808a6a729e9433693d3562db437',NULL,1,NULL,'$2y$12$zeNuegH9O37JbQIqB9L6BO8DT5Xy9gpKWQMBpkv6mZ/ON7ZeeD.Qe',NULL,'2026-12-29 05:07:43','2026-12-29 05:07:43');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `views`
--

DROP TABLE IF EXISTS `views`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `views` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `views_article_id_user_id_unique` (`article_id`,`user_id`),
  KEY `views_user_id_foreign` (`user_id`),
  CONSTRAINT `views_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `views_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2841 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `views`
--

LOCK TABLES `views` WRITE;
/*!40000 ALTER TABLE `views` DISABLE KEYS */;
INSERT INTO `views` (`id`, `article_id`, `user_id`, `created_at`, `updated_at`) VALUES (2701,101,4,'2026-12-27 07:15:00','2026-12-27 07:15:00'),
(2702,101,6,'2026-12-27 07:15:00','2026-12-27 07:15:00'),
(2703,101,14,'2026-12-27 07:15:00','2026-12-27 07:15:00'),
(2704,101,21,'2026-12-27 07:15:00','2026-12-27 07:15:00'),
(2705,101,32,'2026-12-27 07:15:00','2026-12-27 07:15:00'),
(2706,101,40,'2026-12-27 07:15:00','2026-12-27 07:15:00'),
(2707,102,1,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(2708,102,7,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(2709,102,10,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(2710,102,11,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(2711,102,12,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(2712,102,13,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(2713,102,25,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(2714,102,27,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(2715,102,32,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(2716,102,35,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(2717,103,4,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(2718,103,7,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(2719,103,8,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(2720,103,9,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(2721,103,11,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(2722,103,19,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(2723,103,20,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(2724,103,26,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(2725,103,29,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(2726,103,31,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(2727,103,33,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(2728,103,36,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(2729,103,37,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(2730,103,38,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(2731,104,4,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2732,104,6,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2733,104,7,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2734,104,9,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2735,104,11,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2736,104,13,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2737,104,15,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2738,104,20,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2739,104,23,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2740,104,25,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2741,104,27,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2742,104,28,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2743,104,31,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2744,104,33,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2745,104,35,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2746,104,36,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2747,104,37,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2748,104,38,'2026-12-17 10:15:00','2026-12-17 10:15:00'),
(2749,105,2,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2750,105,3,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2751,105,4,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2752,105,7,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2753,105,8,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2754,105,12,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2755,105,13,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2756,105,16,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2757,105,17,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2758,105,20,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2759,105,21,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2760,105,23,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2761,105,25,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2762,105,26,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2763,105,27,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2764,105,29,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2765,105,30,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2766,105,32,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2767,105,33,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2768,105,35,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2769,105,39,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2770,105,40,'2026-12-13 11:15:00','2026-12-13 11:15:00'),
(2771,106,4,'2026-12-08 12:15:00','2026-12-08 12:15:00'),
(2772,106,7,'2026-12-08 12:15:00','2026-12-08 12:15:00'),
(2773,106,15,'2026-12-08 12:15:00','2026-12-08 12:15:00'),
(2774,106,23,'2026-12-08 12:15:00','2026-12-08 12:15:00'),
(2775,106,25,'2026-12-08 12:15:00','2026-12-08 12:15:00'),
(2776,106,36,'2026-12-08 12:15:00','2026-12-08 12:15:00'),
(2777,107,7,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(2778,107,9,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(2779,107,14,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(2780,107,18,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(2781,107,20,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(2782,107,27,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(2783,107,29,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(2784,107,30,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(2785,107,32,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(2786,107,35,'2026-12-02 13:15:00','2026-12-02 13:15:00'),
(2787,108,3,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(2788,108,5,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(2789,108,6,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(2790,108,15,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(2791,108,16,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(2792,108,20,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(2793,108,21,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(2794,108,25,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(2795,108,28,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(2796,108,30,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(2797,108,32,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(2798,108,33,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(2799,108,35,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(2800,108,38,'2026-11-26 14:15:00','2026-11-26 14:15:00'),
(2801,109,2,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2802,109,6,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2803,109,8,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2804,109,9,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2805,109,11,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2806,109,12,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2807,109,13,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2808,109,18,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2809,109,19,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2810,109,20,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2811,109,25,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2812,109,26,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2813,109,27,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2814,109,32,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2815,109,33,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2816,109,36,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2817,109,39,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2818,109,40,'2026-11-18 07:15:00','2026-11-18 07:15:00'),
(2819,110,2,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2820,110,3,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2821,110,6,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2822,110,9,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2823,110,12,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2824,110,13,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2825,110,15,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2826,110,16,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2827,110,17,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2828,110,18,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2829,110,19,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2830,110,22,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2831,110,27,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2832,110,28,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2833,110,29,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2834,110,30,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2835,110,31,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2836,110,34,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2837,110,35,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2838,110,38,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2839,110,39,'2026-11-11 08:15:00','2026-11-11 08:15:00'),
(2840,110,40,'2026-11-11 08:15:00','2026-11-11 08:15:00');
/*!40000 ALTER TABLE `views` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wishlists` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `article_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlists_user_id_article_id_unique` (`user_id`,`article_id`),
  KEY `wishlists_article_id_foreign` (`article_id`),
  CONSTRAINT `wishlists_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlists`
--

LOCK TABLES `wishlists` WRITE;
/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
INSERT INTO `wishlists` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (1,1,101,'2026-12-27 07:15:00','2026-12-27 07:15:00'),
(2,1,102,'2026-12-24 08:15:00','2026-12-24 08:15:00'),
(3,1,103,'2026-12-20 09:15:00','2026-12-20 09:15:00'),
(4,1,104,'2026-12-17 10:15:00','2026-12-17 10:15:00');
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-29  9:07:46
