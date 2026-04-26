<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $blogs = [
            [
                'title' => ['en' => 'Top 5 Summer Fashion Trends This Year', 'ar' => 'أبرز 5 صيحات موضة صيفية هذا العام'],
                'slug'  => 'top-5-summer-fashion-trends',
                'image' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&h=400&fit=crop&auto=format&q=80',
                'description' => [
                    'en' => '<p>Summer is the season to experiment with colour, fabric, and silhouette. This year\'s hottest trends include linen co-ords, vibrant tropical prints, and oversized blazers worn with shorts. Statement sunglasses and strappy sandals complete the look. Whether you prefer minimalist chic or bold maximalism, there is a summer trend waiting for you. Explore our latest collection and find your perfect summer style.</p>',
                    'ar' => '<p>الصيف هو موسم التجريب مع الألوان والأقمشة والقصات. أبرز صيحات هذا العام تشمل مجموعات الكتان المنسقة والطباعات الاستوائية الزاهية والبليزرات الواسعة مع الشورتات. تكمل الإطلالة نظارات شمسية لافتة وصندالات بأربطة. سواء كنت تفضل الأناقة المبسطة أو الجرأة الكاملة، هناك صيحة صيفية تنتظرك. استكشف مجموعتنا الأحدث وجد أسلوب صيفك المثالي.</p>',
                ],
            ],
            [
                'title' => ['en' => 'How to Style Your Denim Jacket 5 Ways', 'ar' => 'كيف ترتدي جاكيت الدنيم بـ5 طرق مختلفة'],
                'slug'  => 'how-to-style-denim-jacket',
                'image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=800&h=400&fit=crop&auto=format&q=80',
                'description' => [
                    'en' => '<p>The denim jacket is one of fashion\'s most versatile pieces. Wear it over a floral dress for a contrast look, layer it under a heavy coat in winter, or throw it over a hoodie for that double-denim moment. You can also style it with tailored trousers for smart casual, or knot it around your waist as a streetwear accessory. The options are truly endless with this wardrobe staple.</p>',
                    'ar' => '<p>جاكيت الدنيم هو أحد أكثر القطع تنوعاً في الموضة. ارتدِه فوق فستان بطباعة زهرية لإطلالة متباينة، أو طبّق عليه طريقة التلبيس تحت معطف ثقيل في الشتاء، أو ارمِه فوق هودي لتلك اللحظة المزدوجة من الدنيم. يمكنك أيضاً تنسيقه مع بنطلون مفصّل للمظهر الكاجوال الأنيق، أو ربطه حول خصرك كإكسسوار ستريت وير. الخيارات لا حصر لها مع هذا الأساسي في خزانة الملابس.</p>',
                ],
            ],
            [
                'title' => ['en' => 'Building the Perfect Capsule Wardrobe', 'ar' => 'بناء خزانة ملابس كبسول مثالية'],
                'slug'  => 'perfect-capsule-wardrobe',
                'image' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?w=800&h=400&fit=crop&auto=format&q=80',
                'description' => [
                    'en' => '<p>A capsule wardrobe is a curated collection of essential, timeless pieces that work seamlessly together. Start with neutral basics: a white tee, crisp chinos, a well-fitted blazer, and quality denim. Add a few statement pieces for personality and rotate seasonally. The key is quality over quantity. Investing in well-made garments saves money long-term and reduces fashion waste. Discover how to shop smart and build a wardrobe that lasts.</p>',
                    'ar' => '<p>خزانة الكبسول هي مجموعة منتقاة من القطع الأساسية والخالدة التي تتناسق مع بعضها بسلاسة. ابدأ بالأساسيات المحايدة: تي شيرت أبيض، شينو أنيق، بليزر جيد الملاءمة، وجينز عالي الجودة. أضف بعض القطع المميزة للشخصية وقم بتدويرها موسمياً. المفتاح هو الجودة على الكمية. الاستثمار في ملابس متقنة الصنع يوفر المال على المدى البعيد ويقلل من نفايات الموضة. اكتشف كيف تتسوق بذكاء وتبني خزانة ملابس تدوم.</p>',
                ],
            ],
            [
                'title' => ['en' => 'Sneaker Culture: A Complete Guide', 'ar' => 'ثقافة السنيكرز: الدليل الشامل'],
                'slug'  => 'sneaker-culture-guide',
                'image' => 'https://images.unsplash.com/photo-1527090526205-beaac8dc3c62?w=800&h=400&fit=crop&auto=format&q=80',
                'description' => [
                    'en' => '<p>Sneakers have evolved from athletic footwear to cultural icons. From classic white leather trainers to limited-edition collaborations, the sneaker world is rich with history and creativity. Knowing how to clean and maintain your sneakers is just as important as choosing the right pair. Pair them with tailored pieces for a high-low mix, or keep it sporty with matching activewear. We break down everything you need to know about building a great sneaker collection.</p>',
                    'ar' => '<p>تطورت السنيكرز من أحذية رياضية إلى أيقونات ثقافية. من الأحذية الجلدية البيضاء الكلاسيكية إلى التعاونات محدودة الإصدار، عالم السنيكرز غني بالتاريخ والإبداع. معرفة كيفية تنظيف وصيانة سنيكرزك لا تقل أهمية عن اختيار الزوج المناسب. نسّقها مع قطع مفصّلة لمزيج راقٍ وعادي، أو احتفظ بالإطلالة الرياضية مع ملابس رياضية متناسقة. نشرح كل ما تحتاج معرفته عن بناء مجموعة سنيكرز رائعة.</p>',
                ],
            ],
            [
                'title' => ['en' => 'Sustainable Fashion: Shop Smart, Waste Less', 'ar' => 'الموضة المستدامة: تسوق بذكاء وقلل الهدر'],
                'slug'  => 'sustainable-fashion-tips',
                'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800&h=400&fit=crop&auto=format&q=80',
                'description' => [
                    'en' => '<p>The fashion industry is one of the world\'s largest polluters, but small choices can make a big difference. Opting for organic cotton, recycled fabrics, and locally-made garments reduces your carbon footprint. Buying fewer, higher-quality pieces and caring for them properly extends their lifespan. Explore second-hand shops for unique finds. Fashion can be both stylish and responsible — discover how to make the shift towards a more sustainable wardrobe.</p>',
                    'ar' => '<p>تعد صناعة الأزياء من أكبر الملوثين في العالم، لكن الخيارات الصغيرة يمكن أن تحدث فرقاً كبيراً. اختيار القطن العضوي والأقمشة المعاد تدويرها والملابس المصنعة محلياً يقلل من بصمتك الكربونية. شراء قطع أقل وأعلى جودة والعناية بها بشكل صحيح يمدد عمرها. استكشف متاجر المستعمل للعثور على قطع فريدة. يمكن للموضة أن تكون أنيقة ومسؤولة — اكتشف كيف تتحول نحو خزانة ملابس أكثر استدامة.</p>',
                ],
            ],
            [
                'title' => ['en' => 'The Art of Accessorizing Every Outfit', 'ar' => 'فن الإكسسوار لكل إطلالة'],
                'slug'  => 'art-of-accessorizing',
                'image' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=800&h=400&fit=crop&auto=format&q=80',
                'description' => [
                    'en' => '<p>Accessories can transform a basic outfit into a head-turning look. A statement belt cinches the waist and adds structure; a silk scarf tied around a bag handle brings colour and movement; layered necklaces add depth to a simple neckline. The rule of thumb: choose one focal accessory and keep the rest minimal. Invest in a quality watch, a versatile bag, and a classic pair of sunglasses — these three pieces work with almost any outfit.</p>',
                    'ar' => '<p>يمكن للإكسسوارات أن تحوّل إطلالة بسيطة إلى مظهر لافت للنظر. حزام مميز يضيق الخصر ويضيف هيكلاً؛ وشاح حريري مربوط حول مقبض الحقيبة يضيف لوناً وحركة؛ والقلادات المتعددة تضيف عمقاً لفتحة رقبة بسيطة. القاعدة: اختر إكسسواراً محورياً واحداً وابقِ الباقي مبسطاً. استثمر في ساعة جيدة، وحقيبة متعددة الاستخدامات، وزوج كلاسيكي من النظارات الشمسية — هذه القطع الثلاث تناسب أي إطلالة تقريباً.</p>',
                ],
            ],
            [
                'title' => ['en' => 'Winter Layering: Stay Warm & Stylish', 'ar' => 'التلبيس الشتوي: ابقَ دافئاً وأنيقاً'],
                'slug'  => 'winter-layering-guide',
                'image' => 'https://images.unsplash.com/photo-1548115009-2f62b12266c5?w=800&h=400&fit=crop&auto=format&q=80',
                'description' => [
                    'en' => '<p>Mastering layering is the secret to looking great in winter. Start with a moisture-wicking base layer, add a mid-layer like a fitted knit or fleece, and finish with an outer layer such as a structured coat or puffer jacket. Play with textures: combine smooth leather with chunky knit, or denim with wool. Scarves, beanies, and gloves are not just functional — they are style opportunities. Learn how to build outfits that keep you warm without sacrificing an inch of style.</p>',
                    'ar' => '<p>إتقان أسلوب التلبيس هو سر الإطلالة الرائعة في الشتاء. ابدأ بطبقة أساسية سريعة الجفاف، أضف طبقة وسطى كسترة محبوكة أو فليس، وأنهِ بطبقة خارجية كمعطف هيكلي أو جاكيت منفوخ. العب مع القوام: امزج الجلد الناعم مع المحبوك السميك، أو الدنيم مع الصوف. الأوشحة والقبعات والقفازات ليست وظيفية فحسب — بل هي فرص للأناقة. تعلم كيف تبني إطلالات تبقيك دافئاً دون التضحية بذرة من أناقتك.</p>',
                ],
            ],
            [
                'title' => ['en' => 'Street Style Inspiration for Every Budget', 'ar' => 'إلهام ستريت ستايل لكل الميزانيات'],
                'slug'  => 'street-style-inspiration',
                'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&h=400&fit=crop&auto=format&q=80',
                'description' => [
                    'en' => '<p>Street style is about self-expression — not designer labels or budget. Some of the most iconic looks combine high-street finds with vintage pieces or thrifted gems. The key ingredients are confidence, a strong silhouette, and a point of difference. Oversized hoodies with slim trousers, graphic tees under blazers, chunky sneakers with tailored shorts — mix unexpected pieces and make the look yours. Get inspired by our street style roundup from fashion weeks around the world.</p>',
                    'ar' => '<p>ستريت ستايل يتعلق بالتعبير عن الذات — وليس بتسميات المصممين أو الميزانية. بعض أبرز الإطلالات تجمع قطعاً من الشارع مع قطع خمر أو كنوز من المتاجر المستعملة. المكونات الرئيسية هي الثقة، والقصة القوية، ونقطة تميز. هودي واسعة مع بنطلون ضيق، تي شيرتات رسومات تحت بليزرات، أحذية سنيكرز ضخمة مع شورتات مفصّلة — امزج قطعاً غير متوقعة واجعل الإطلالة خاصتك. استلهم الإلهام من جولة ستريت ستايل من أسابيع الموضة حول العالم.</p>',
                ],
            ],
        ];

        foreach ($blogs as $blog) {
            Blog::create($blog);
        }
    }
}
