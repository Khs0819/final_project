<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Type;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $types = Type::all()->keyBy(fn($t) => $t->name['en']);

        $products = [
            // ── T-Shirts ────────────────────────────────────────────────
            [
                'name'        => ['en' => 'Classic White Tee', 'ar' => 'تي شيرت أبيض كلاسيكي'],
                'image'       => 'https://images.unsplash.com/photo-1581655353564-df123a1eb820?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 99.00,
                'sale_price'  => 79.00,
                'description' => [
                    'en' => 'A timeless white cotton tee that pairs with everything. Made from 100% premium combed cotton for all-day comfort.',
                    'ar' => 'تي شيرت قطني أبيض كلاسيكي يناسب جميع الإطلالات. مصنوع من قطن ممشط 100% لراحة طوال اليوم.',
                ],
                'type' => 'T-Shirts',
            ],
            [
                'name'        => ['en' => 'Graphic Print Tee', 'ar' => 'تي شيرت برسومات'],
                'image'       => 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 129.00,
                'sale_price'  => null,
                'description' => [
                    'en' => 'Express your style with this bold graphic tee. Features a unique artistic print on soft jersey fabric.',
                    'ar' => 'عبّر عن أسلوبك بهذا التي شيرت بالطباعة الجريئة. بطباعة فنية مميزة على قماش جيرسيه ناعم.',
                ],
                'type' => 'T-Shirts',
            ],
            [
                'name'        => ['en' => 'Striped Polo Shirt', 'ar' => 'قميص بولو مخطط'],
                'image'       => 'https://images.unsplash.com/photo-1562157873-818bc0726f68?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 149.00,
                'sale_price'  => 119.00,
                'description' => [
                    'en' => 'Classic striped polo with a comfortable collar. Perfect for casual outings and semi-formal settings.',
                    'ar' => 'بولو مخطط كلاسيكي بياقة مريحة. مثالي للخروجات العادية والمناسبات شبه الرسمية.',
                ],
                'type' => 'T-Shirts',
            ],
            [
                'name'        => ['en' => 'V-Neck Cotton Tee', 'ar' => 'تي شيرت قطني V نك'],
                'image'       => 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 89.00,
                'sale_price'  => null,
                'description' => [
                    'en' => 'Lightweight V-neck tee in premium cotton. A wardrobe staple available in multiple colours.',
                    'ar' => 'تي شيرت خفيف الوزن بياقة V من القطن الفاخر. أساسي في خزانة الملابس متوفر بألوان متعددة.',
                ],
                'type' => 'T-Shirts',
            ],
            [
                'name'        => ['en' => 'Oversized Drop-Shoulder Tee', 'ar' => 'تي شيرت أوفر سايز'],
                'image'       => 'https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 139.00,
                'sale_price'  => 109.00,
                'description' => [
                    'en' => 'Trendy oversized fit with dropped shoulders. Relaxed and streetwear-ready for a modern look.',
                    'ar' => 'قصة أوفر سايز عصرية بأكتاف منخفضة. إطلالة ستريت وير مريحة وعصرية.',
                ],
                'type' => 'T-Shirts',
            ],

            // ── Pants & Jeans ────────────────────────────────────────────
            [
                'name'        => ['en' => 'Slim Fit Jeans', 'ar' => 'جينز ضيق'],
                'image'       => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 199.00,
                'sale_price'  => 159.00,
                'description' => [
                    'en' => 'Classic slim-fit jeans in durable denim. A versatile essential that works from day to night.',
                    'ar' => 'جينز ضيق كلاسيكي من الدنيم المتين. أساسي متعدد الاستخدامات يناسب النهار والليل.',
                ],
                'type' => 'Pants & Jeans',
            ],
            [
                'name'        => ['en' => 'Cargo Pants', 'ar' => 'بنطلون كارغو'],
                'image'       => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 229.00,
                'sale_price'  => null,
                'description' => [
                    'en' => 'Functional cargo pants with multiple pockets. Built for utility and style in equal measure.',
                    'ar' => 'بنطلون كارغو عملي بجيوب متعددة. يجمع بين الوظيفة والأناقة بشكل متوازن.',
                ],
                'type' => 'Pants & Jeans',
            ],
            [
                'name'        => ['en' => 'Classic Chinos', 'ar' => 'شينو كلاسيكي'],
                'image'       => 'https://images.unsplash.com/photo-1593030761757-71fae45fa0e7?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 189.00,
                'sale_price'  => 149.00,
                'description' => [
                    'en' => 'Tailored chinos in a refined cotton blend. Effortlessly smart for office or casual wear.',
                    'ar' => 'شينو مفصّل من خليط قطني راقٍ. ذكي بسهولة للمكتب أو الإطلالات اليومية.',
                ],
                'type' => 'Pants & Jeans',
            ],
            [
                'name'        => ['en' => 'Jogger Pants', 'ar' => 'بنطلون جوجر'],
                'image'       => 'https://images.unsplash.com/photo-1509551388413-e18d0ac5d495?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 169.00,
                'sale_price'  => null,
                'description' => [
                    'en' => 'Soft jogger pants with elasticated waist and cuffs. Comfortable enough for the gym or a casual day out.',
                    'ar' => 'بنطلون جوجر ناعم بخصر وكفوف مطاطية. مريح للصالة الرياضية أو اليوم العادي.',
                ],
                'type' => 'Pants & Jeans',
            ],
            [
                'name'        => ['en' => 'Straight Cut Jeans', 'ar' => 'جينز مستقيم القطعة'],
                'image'       => 'https://images.unsplash.com/photo-1588099768523-f4e6a5679d88?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 219.00,
                'sale_price'  => 179.00,
                'description' => [
                    'en' => 'Timeless straight-cut jeans with a mid-rise waist. A modern take on a classic silhouette.',
                    'ar' => 'جينز مستقيم خالد الطراز بخصر متوسط الارتفاع. نظرة عصرية على تصميم كلاسيكي.',
                ],
                'type' => 'Pants & Jeans',
            ],

            // ── Jackets ──────────────────────────────────────────────────
            [
                'name'        => ['en' => 'Leather Biker Jacket', 'ar' => 'جاكيت جلد موتوسيكل'],
                'image'       => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 599.00,
                'sale_price'  => 499.00,
                'description' => [
                    'en' => 'Iconic leather biker jacket with asymmetric zip. Crafted from genuine leather for lasting quality.',
                    'ar' => 'جاكيت جلد موتوسيكل أيقوني بسحاب غير متماثل. مصنوع من جلد حقيقي لجودة دائمة.',
                ],
                'type' => 'Jackets',
            ],
            [
                'name'        => ['en' => 'Denim Jacket', 'ar' => 'جاكيت دنيم'],
                'image'       => 'https://images.unsplash.com/photo-1516762689617-e1cffcef479d?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 299.00,
                'sale_price'  => null,
                'description' => [
                    'en' => 'Classic denim jacket that never goes out of style. Lightweight and perfect for layering.',
                    'ar' => 'جاكيت دنيم كلاسيكي لا يخرج من الموضة. خفيف الوزن ومثالي للتلبيس فوق بعضه.',
                ],
                'type' => 'Jackets',
            ],
            [
                'name'        => ['en' => 'Windbreaker Jacket', 'ar' => 'جاكيت ريح'],
                'image'       => 'https://images.unsplash.com/photo-1552902865-b72c031ac5ea?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 349.00,
                'sale_price'  => 279.00,
                'description' => [
                    'en' => 'Lightweight windbreaker with water-resistant coating. Packable and ideal for outdoor adventures.',
                    'ar' => 'جاكيت ريح خفيف الوزن بطلاء مقاوم للماء. قابل للطي ومثالي للمغامرات الخارجية.',
                ],
                'type' => 'Jackets',
            ],
            [
                'name'        => ['en' => 'Puffer Jacket', 'ar' => 'جاكيت منفوخ'],
                'image'       => 'https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 459.00,
                'sale_price'  => null,
                'description' => [
                    'en' => 'Warm puffer jacket with premium insulation. Keeps you cozy in the coldest weather without bulk.',
                    'ar' => 'جاكيت منفوخ دافئ بعزل فاخر. يبقيك دافئاً في أبرد الأجواء دون ضخامة.',
                ],
                'type' => 'Jackets',
            ],
            [
                'name'        => ['en' => 'Bomber Jacket', 'ar' => 'بومبر جاكيت'],
                'image'       => 'https://images.unsplash.com/photo-1563861826100-9cb868fdbe1c?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 379.00,
                'sale_price'  => 319.00,
                'description' => [
                    'en' => 'Stylish bomber jacket with ribbed cuffs and hem. A street-style favourite for every season.',
                    'ar' => 'جاكيت بومبر أنيق بكفوف وحاشية مضلعة. مفضل ستريت ستايل لكل الفصول.',
                ],
                'type' => 'Jackets',
            ],

            // ── Shoes & Footwear ─────────────────────────────────────────
            [
                'name'        => ['en' => 'White Leather Sneakers', 'ar' => 'حذاء رياضي جلدي أبيض'],
                'image'       => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 299.00,
                'sale_price'  => 249.00,
                'description' => [
                    'en' => 'Clean white leather sneakers with cushioned sole. The perfect everyday trainer for a minimal look.',
                    'ar' => 'حذاء رياضي جلدي أبيض نظيف بنعل مبطن. الحذاء اليومي المثالي لإطلالة مينيمال.',
                ],
                'type' => 'Shoes & Footwear',
            ],
            [
                'name'        => ['en' => 'Oxford Dress Shoes', 'ar' => 'حذاء أوكسفورد رسمي'],
                'image'       => 'https://images.unsplash.com/photo-1519689680058-324335c77eba?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 399.00,
                'sale_price'  => null,
                'description' => [
                    'en' => 'Elegant Oxford shoes in polished leather. Refined craftsmanship for formal occasions.',
                    'ar' => 'حذاء أوكسفورد أنيق من جلد مصقول. حرفية راقية للمناسبات الرسمية.',
                ],
                'type' => 'Shoes & Footwear',
            ],
            [
                'name'        => ['en' => 'Running Shoes', 'ar' => 'حذاء جري'],
                'image'       => 'https://images.unsplash.com/photo-1595950653106-bde9a93bf2ce?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 349.00,
                'sale_price'  => 289.00,
                'description' => [
                    'en' => 'High-performance running shoes with responsive cushioning. Engineered for speed and comfort.',
                    'ar' => 'حذاء جري عالي الأداء بتوسيد متجاوب. مصمم للسرعة والراحة.',
                ],
                'type' => 'Shoes & Footwear',
            ],
            [
                'name'        => ['en' => 'Suede Casual Loafers', 'ar' => 'لوفر كاجوال سويد'],
                'image'       => 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 279.00,
                'sale_price'  => null,
                'description' => [
                    'en' => 'Slip-on suede loafers with leather lining. Effortlessly casual and comfortable all day.',
                    'ar' => 'لوفر سويد سهل الارتداء ببطانة جلدية. كاجوال بلا عناء ومريح طوال اليوم.',
                ],
                'type' => 'Shoes & Footwear',
            ],
            [
                'name'        => ['en' => 'Chelsea Ankle Boots', 'ar' => 'بوت كاحل تشيلسي'],
                'image'       => 'https://images.unsplash.com/photo-1605812860427-4024433a70fd?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 449.00,
                'sale_price'  => 369.00,
                'description' => [
                    'en' => 'Sleek Chelsea boots with elastic side panels. Versatile enough to dress up or down any outfit.',
                    'ar' => 'بوت تشيلسي أنيق بألسنة مطاطية جانبية. متعدد الاستخدامات لإطلالات رسمية وعادية.',
                ],
                'type' => 'Shoes & Footwear',
            ],

            // ── Accessories ──────────────────────────────────────────────
            [
                'name'        => ['en' => 'Classic Leather Watch', 'ar' => 'ساعة جلدية كلاسيكية'],
                'image'       => 'https://images.unsplash.com/photo-1524592094714-0f0654e0b864?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 499.00,
                'sale_price'  => 399.00,
                'description' => [
                    'en' => 'Timeless leather-strap watch with a clean dial. A refined accessory for any occasion.',
                    'ar' => 'ساعة بسير جلدي خالدة بوجه نظيف. إكسسوار راقٍ لكل مناسبة.',
                ],
                'type' => 'Accessories',
            ],
            [
                'name'        => ['en' => 'Premium Leather Belt', 'ar' => 'حزام جلدي فاخر'],
                'image'       => 'https://images.unsplash.com/photo-1624913503273-5f9c4e980dba?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 149.00,
                'sale_price'  => null,
                'description' => [
                    'en' => 'Full-grain leather belt with brushed metal buckle. A durable essential for any wardrobe.',
                    'ar' => 'حزام جلدي كامل الحبة بإبزيم معدني مصقول. أساسي متين لأي خزانة ملابس.',
                ],
                'type' => 'Accessories',
            ],
            [
                'name'        => ['en' => 'Polarized Sunglasses', 'ar' => 'نظارة شمسية مستقطبة'],
                'image'       => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 249.00,
                'sale_price'  => 199.00,
                'description' => [
                    'en' => 'Stylish polarized sunglasses with UV400 protection. Combines sharp style with eye care.',
                    'ar' => 'نظارة شمسية أنيقة مستقطبة بحماية UV400. تجمع بين الأناقة والعناية بالعيون.',
                ],
                'type' => 'Accessories',
            ],
            [
                'name'        => ['en' => 'Merino Wool Scarf', 'ar' => 'وشاح صوف ميرينو'],
                'image'       => 'https://images.unsplash.com/photo-1483721310020-03333e577078?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 179.00,
                'sale_price'  => null,
                'description' => [
                    'en' => 'Soft merino wool scarf in a classic plaid pattern. Keeps you warm while looking polished.',
                    'ar' => 'وشاح صوف ميرينو ناعم بنقشة كاروه كلاسيكية. يبقيك دافئاً مع إطلالة أنيقة.',
                ],
                'type' => 'Accessories',
            ],
            [
                'name'        => ['en' => 'Canvas Backpack', 'ar' => 'حقيبة ظهر كانفاس'],
                'image'       => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a77?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 229.00,
                'sale_price'  => 189.00,
                'description' => [
                    'en' => 'Durable canvas backpack with padded laptop sleeve and multiple compartments.',
                    'ar' => 'حقيبة ظهر كانفاس متينة بحجرة مبطنة للحاسوب وجيوب متعددة.',
                ],
                'type' => 'Accessories',
            ],

            // ── Sportswear ────────────────────────────────────────────────
            [
                'name'        => ['en' => 'Athletic Shorts', 'ar' => 'شورت رياضي'],
                'image'       => 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 99.00,
                'sale_price'  => null,
                'description' => [
                    'en' => 'Lightweight athletic shorts with quick-dry fabric. Ideal for training, running, or the gym.',
                    'ar' => 'شورت رياضي خفيف بقماش سريع الجفاف. مثالي للتدريب والجري والصالة الرياضية.',
                ],
                'type' => 'Sportswear',
            ],
            [
                'name'        => ['en' => 'Compression Training Top', 'ar' => 'توب ضغط رياضي'],
                'image'       => 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 149.00,
                'sale_price'  => 119.00,
                'description' => [
                    'en' => 'Performance compression top with moisture-wicking technology. Supports muscles during intense workouts.',
                    'ar' => 'توب ضغط عالي الأداء بتقنية سحب الرطوبة. يدعم العضلات خلال التمارين الشاقة.',
                ],
                'type' => 'Sportswear',
            ],
            [
                'name'        => ['en' => 'Yoga Leggings', 'ar' => 'ليغنز يوغا'],
                'image'       => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 169.00,
                'sale_price'  => null,
                'description' => [
                    'en' => 'High-waisted yoga leggings in four-way stretch fabric. Move freely through every pose.',
                    'ar' => 'ليغنز يوغا بخصر عالٍ من قماش بأربعة اتجاهات تمدد. تحرك بحرية في كل وضعية.',
                ],
                'type' => 'Sportswear',
            ],
            [
                'name'        => ['en' => 'Training Hoodie', 'ar' => 'هودي تدريب'],
                'image'       => 'https://images.unsplash.com/photo-1535353011327-b4fc0527cf1a?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 199.00,
                'sale_price'  => 159.00,
                'description' => [
                    'en' => 'Warm-up hoodie in brushed fleece fabric. Perfect for pre and post workout sessions.',
                    'ar' => 'هودي إحماء من قماش فليس مفرشى. مثالي لجلسات ما قبل التمرين وما بعده.',
                ],
                'type' => 'Sportswear',
            ],
            [
                'name'        => ['en' => 'Sports Tank Top', 'ar' => 'تانك توب رياضي'],
                'image'       => 'https://images.unsplash.com/photo-1571945153237-4929e783af4a?w=400&h=500&fit=crop&auto=format&q=80',
                'price'       => 89.00,
                'sale_price'  => null,
                'description' => [
                    'en' => 'Breathable mesh tank top for high-intensity workouts. Keeps you cool and dry under pressure.',
                    'ar' => 'تانك توب شبكي تنفسي للتمارين عالية الكثافة. يبقيك بارداً وجافاً تحت الضغط.',
                ],
                'type' => 'Sportswear',
            ],
        ];

        foreach ($products as $data) {
            $typeName = $data['type'];
            unset($data['type']);

            $data['type_id'] = $types[$typeName]->id ?? null;

            Product::create($data);
        }
    }
}
