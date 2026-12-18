<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlacksmithProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $categories = $this->categories();
            $categorySlugs = array_column($categories, 'slug');
            $productSlugs = collect($categories)->pluck('products')->flatten(1)->pluck('slug')->all();

            // Old categories and products are soft-deleted, not erased.
            ProductCategory::whereNotIn('slug', $categorySlugs)->get()->each->delete();
            Product::whereNotIn('slug', $productSlugs)->get()->each->delete();

            foreach ($categories as $data) {
                $category = ProductCategory::withTrashed()->firstOrNew(['slug' => $data['slug']]);
                $category->uuid = $category->uuid ?: (string) Str::uuid();
                $category->fill([
                    'name' => $data['name'],
                    'image' => $data['image'],
                    'description' => $this->html($data['paragraphs'], $data['tagline']),
                    'seo_title' => $data['name'] . ' | Blacksmith Engineering',
                    'seo_description' => Str::limit($data['paragraphs'][0], 155, ''),
                    'seo_keywords' => implode(', ', array_column($data['products'], 'name')),
                    'is_active' => 1,
                ]);
                $category->deleted_at = null;
                $category->save();

                foreach ($data['products'] as $item) {
                    $description = $this->html($item['about'])
                        . "\n<h3>Engineering &amp; Manufacturing</h3>\n<p>" . e($data['engineering']) . '</p>'
                        . "\n<h3>Key Design Considerations</h3>\n<ul>"
                        . collect($data['considerations'])->map(fn ($point) => '<li>' . e($point) . '</li>')->implode('')
                        . '</ul>'
                        . "\n<blockquote><p>" . e($data['tagline']) . '</p></blockquote>';

                    $product = Product::withTrashed()->firstOrNew(['slug' => $item['slug']]);
                    $product->uuid = $product->uuid ?: (string) Str::uuid();
                    $product->fill([
                        'name' => $item['name'],
                        'product_category_id' => $category->id,
                        'image' => $item['image'],
                        'short_description' => $item['short'],
                        'description' => $description,
                        'seo_title' => $item['name'] . ' | ' . $data['name'] . ' | Blacksmith Engineering',
                        'seo_description' => Str::limit($item['short'], 155, ''),
                        'seo_keywords' => strtolower($item['name']) . ', ' . strtolower($data['name']) . ', blacksmith engineering',
                        'is_active' => 1,
                    ]);
                    $product->deleted_at = null;
                    $product->save();
                }
            }
        });
    }

    private function html(array $paragraphs, ?string $tagline = null): string
    {
        $html = collect($paragraphs)->map(fn ($paragraph) => '<p>' . e($paragraph) . '</p>')->implode("\n");

        return $tagline ? $html . "\n<blockquote><p>" . e($tagline) . '</p></blockquote>' : $html;
    }

    private function categories(): array
    {
        $img = fn ($path) => 'assets/frontend/img/' . $path;

        return [
            [
                'slug' => 'transport-frames-and-skids',
                'name' => 'Engineered Transport Frames & Skids',
                'image' => $img('case/project-10d.jpg'),
                'paragraphs' => [
                    'At Blacksmith Engineering, we design and manufacture robust, engineered transport frames and skids for the safe transportation of heavy equipment and industrial components to project and operational sites.',
                    'Each frame and skid is carefully engineered to suit its intended application, taking into consideration transportation loads, operational loading conditions, lifting requirements, load distribution and structural performance. Our designs are developed with reference to relevant Australian Standards and applicable NHVR and NTC requirements and guidelines, as relevant to the intended application.',
                    'Leveraging advanced 3D modelling and engineering simulation capabilities, we assess structural integrity and performance under defined transportation and operational loading conditions. This engineering-led approach enables us to validate the design, establish its suitability for the intended service conditions and provide engineering certification and supporting documentation where required.',
                    'From initial concept and detailed engineering through to fabrication, inspection and final delivery, Blacksmith maintains a strong focus on quality, structural integrity and practical functionality.',
                ],
                'tagline' => 'Every transport frame and skid is engineered with purpose, validated for its intended loading conditions and manufactured to deliver reliability throughout its specified design life.',
                'engineering' => 'Designs are developed with reference to relevant Australian Standards and applicable NHVR and NTC requirements and guidelines, as relevant to the intended application. Using advanced 3D modelling and engineering simulation, we assess structural integrity and performance under defined transportation and operational loading conditions, and provide engineering certification and supporting documentation where required.',
                'considerations' => [
                    'Transportation loads and operational loading conditions',
                    'Lifting requirements',
                    'Load distribution',
                    'Structural performance and integrity',
                    'Practical functionality from fabrication through to final delivery',
                ],
                'products' => [
                    [
                        'slug' => 'engineered-transport-frames',
                        'name' => 'Engineered Transport Frames',
                        'image' => $img('case/project-10d.jpg'),
                        'short' => 'Robust, engineered transport frames for the safe transportation of heavy equipment and industrial components to project and operational sites.',
                        'about' => [
                            'Blacksmith Engineering designs and manufactures engineered transport frames that securely support heavy equipment and industrial components while they are moved to project and operational sites.',
                            'Each frame is engineered to suit the equipment it carries and the way it will be transported and lifted, so it performs reliably from loading through to final placement.',
                        ],
                    ],
                    [
                        'slug' => 'engineered-equipment-skids',
                        'name' => 'Engineered Equipment Skids',
                        'image' => $img('case/case-6b.jpg'),
                        'short' => 'Engineered skids for the safe transportation, handling and placement of heavy equipment and industrial components.',
                        'about' => [
                            'Our engineered skids provide a stable, structurally sound base for heavy equipment and industrial components that need to be transported to, and positioned at, project and operational sites.',
                            'Each skid is designed around its intended application, taking into account how the equipment will be transported, lifted and supported in service.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'industrial-storage-and-handling',
                'name' => 'Industrial Storage & Handling',
                'image' => $img('service/service-11c.jpg'),
                'paragraphs' => [
                    'Blacksmith Engineering designs and manufactures a diverse range of engineered storage, handling and access solutions to meet the demanding requirements of industrial, fabrication, transport and operational environments.',
                    'Our product range includes custom storage racks, equipment storage frames, gas cylinder storage frames, and industrial trestles. Each product is engineered to suit its specific application, with careful consideration given to structural strength, load-bearing capacity, stability, functionality, safety and intended service life.',
                    'Combining practical fabrication expertise with advanced engineering design and structural analysis capabilities, we develop solutions that are not only robust and functional but also engineered for long-term performance and reliability.',
                    'From initial design and structural assessment through to fabrication, inspection and final delivery, every product is developed with a strong focus on engineering integrity, quality and compliance with applicable standards and requirements.',
                    'Where required, engineering calculations, design verification and certification are provided to demonstrate suitability for the intended application.',
                ],
                'tagline' => 'Engineered for performance. Manufactured for durability. Built for long-term reliability.',
                'engineering' => 'Each product combines practical fabrication expertise with engineering design and structural analysis, and is fabricated, inspected and delivered with a strong focus on engineering integrity, quality and compliance with applicable standards and requirements. Where required, engineering calculations, design verification and certification are provided to demonstrate suitability for the intended application.',
                'considerations' => [
                    'Structural strength',
                    'Load-bearing capacity',
                    'Stability',
                    'Functionality and safety',
                    'Intended service life',
                ],
                'products' => [
                    [
                        'slug' => 'custom-storage-racks',
                        'name' => 'Custom Storage Racks',
                        'image' => $img('service/service-11c.jpg'),
                        'short' => 'Custom storage racks engineered for strength, stability and long-term reliability in industrial environments.',
                        'about' => [
                            'Blacksmith Engineering designs and manufactures custom storage racks to organise and safely store materials, components and equipment in industrial, fabrication, transport and operational environments.',
                            'Each rack is engineered around what it needs to hold and where it will be used, giving you a storage solution that fits your space and your operation.',
                        ],
                    ],
                    [
                        'slug' => 'equipment-storage-frames',
                        'name' => 'Equipment Storage Frames',
                        'image' => $img('case/project-11d.jpg'),
                        'short' => 'Engineered equipment storage frames that keep equipment secure, organised and accessible.',
                        'about' => [
                            'Our equipment storage frames are designed to hold and protect equipment safely when it is not in use, whether in the workshop, the yard or on site.',
                            'Frames are engineered to suit the specific equipment and handling methods involved, with careful consideration of load-bearing capacity and stability.',
                        ],
                    ],
                    [
                        'slug' => 'gas-cylinder-storage-frames',
                        'name' => 'Gas Cylinder Storage Frames',
                        'image' => $img('service/service-7c.jpg'),
                        'short' => 'Engineered gas cylinder storage frames for the safe, secure and organised storage of gas cylinders.',
                        'about' => [
                            'Blacksmith Engineering manufactures gas cylinder storage frames that keep cylinders secure and organised in workshops, fabrication facilities and operational sites.',
                            'Each frame is engineered to suit its specific application, with safety, stability and practical day-to-day functionality at the centre of the design.',
                        ],
                    ],
                    [
                        'slug' => 'industrial-trestles',
                        'name' => 'Industrial Trestles',
                        'image' => $img('service/service-6b.jpg'),
                        'short' => 'Heavy-duty industrial trestles engineered to provide stable, reliable support for fabrication and industrial work.',
                        'about' => [
                            'Our industrial trestles provide strong, stable support for materials, components and fabrication work in demanding industrial environments.',
                            'Each trestle is engineered with careful consideration of the loads it will carry, its stability in use and its intended service life.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'engineered-access-systems',
                'name' => 'Engineered Access Systems – Ladders, Platforms & Stairways',
                'image' => $img('service/service-2a.jpg'),
                'paragraphs' => [
                    'Blacksmith Engineering designs and manufactures a comprehensive range of industrial access solutions, including access ladders, working platforms, stairways, walkways, handrails and associated structural components.',
                    'Our access systems are engineered with reference to AS 1657 – Fixed Platforms, Walkways, Stairways and Ladders – Design, Construction and Installation, ensuring that applicable design and safety requirements are considered throughout the engineering and manufacturing process.',
                    'We offer both standard configurations and fully customised access solutions, tailored to suit specific site conditions, equipment layouts, operational requirements and client specifications.',
                    'Combining detailed engineering design, structural assessment and practical fabrication expertise, we deliver robust, functional and durable access systems designed for safe and reliable operation in demanding industrial environments.',
                    'From individual access ladders and maintenance platforms to complete interconnected stairway and walkway systems, Blacksmith provides end-to-end solutions covering engineering, fabrication, inspection and final delivery.',
                ],
                'tagline' => 'Designed for safe access. Engineered to meet standards. Built for demanding industrial environments.',
                'engineering' => 'Our access systems are engineered with reference to AS 1657 – Fixed Platforms, Walkways, Stairways and Ladders – Design, Construction and Installation. We offer both standard configurations and fully customised solutions, and handle engineering, fabrication, inspection and final delivery end to end.',
                'considerations' => [
                    'Applicable design and safety requirements of AS 1657',
                    'Site conditions and equipment layouts',
                    'Operational requirements and client specifications',
                    'Structural assessment',
                    'Safe and reliable operation in demanding industrial environments',
                ],
                'products' => [
                    [
                        'slug' => 'access-ladders',
                        'name' => 'Access Ladders',
                        'image' => $img('case/project-13d.jpg'),
                        'short' => 'Engineered industrial access ladders designed for safe and reliable access in demanding industrial environments.',
                        'about' => [
                            'Blacksmith Engineering designs and manufactures industrial access ladders that provide safe, dependable access to plant, equipment and elevated work areas.',
                            'Ladders can be supplied in standard configurations or fully customised to suit specific site conditions, equipment layouts and client specifications.',
                        ],
                    ],
                    [
                        'slug' => 'working-platforms',
                        'name' => 'Working Platforms',
                        'image' => $img('service/service-2a.jpg'),
                        'short' => 'Engineered working and maintenance platforms that provide safe, stable access to equipment and work areas.',
                        'about' => [
                            'Our working platforms give operators and maintenance teams a safe, stable place to work at height, from individual maintenance platforms to larger platform structures.',
                            'Each platform is engineered to suit its site conditions, the equipment it serves and the way it will be used day to day.',
                        ],
                    ],
                    [
                        'slug' => 'industrial-stairways',
                        'name' => 'Industrial Stairways',
                        'image' => $img('case/project-14d.jpg'),
                        'short' => 'Engineered industrial stairways designed for safe and reliable access between levels.',
                        'about' => [
                            'Blacksmith Engineering designs and manufactures industrial stairways that provide safe access between levels on plant, equipment and structures.',
                            'Stairways can be supplied as standalone access or as part of complete interconnected stairway and walkway systems.',
                        ],
                    ],
                    [
                        'slug' => 'industrial-walkways',
                        'name' => 'Industrial Walkways',
                        'image' => $img('case/case-2a.jpg'),
                        'short' => 'Engineered industrial walkways providing safe, continuous access across plant, equipment and structures.',
                        'about' => [
                            'Our industrial walkways create safe, continuous access routes across plant areas, equipment and elevated structures.',
                            'Walkways are engineered to suit specific site conditions and equipment layouts, and can be combined with stairways, platforms and handrails as a complete access system.',
                        ],
                    ],
                    [
                        'slug' => 'handrails-and-structural-components',
                        'name' => 'Handrails & Structural Components',
                        'image' => $img('case/project-17d.jpg'),
                        'short' => 'Engineered handrails and associated structural components for platforms, stairways and walkways.',
                        'about' => [
                            'Blacksmith Engineering manufactures handrails and associated structural components that complete and protect platforms, stairways, walkways and other access systems.',
                            'Handrails and components are engineered and fabricated to suit the access system they serve, whether supplied with a new access system or as part of a customised solution.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'industrial-workbenches-and-tooling-trollies',
                'name' => 'Industrial Workbenches & Tooling trollies',
                'image' => $img('service/service-5b.jpg'),
                'paragraphs' => [
                    'Our product range includes heavy-duty industrial workbenches, toolboxes, mobile tool trolleys, equipment storage boxes, stacking frames and customised storage solutions.',
                    'Each product can be tailored to suit specific operational requirements, with careful consideration given to structural strength, load capacity, functionality, accessibility, durability and efficient use of workspace.',
                    'Combining engineering design capabilities with in-house fabrication expertise, we deliver practical and robust products built to withstand demanding workshop and industrial conditions. From individual workshop equipment to purpose-designed storage and material handling systems, we offer flexibility in dimensions, configurations, materials and finishes.',
                    'Whether it is a customised workbench, a mobile tool storage solution or a heavy-duty stacking frame, Blacksmith delivers products that combine practical functionality with engineering integrity and quality manufacturing.',
                ],
                'tagline' => 'Designed around your operation. Built for industrial performance. Made to last.',
                'engineering' => 'Combining engineering design capabilities with in-house fabrication expertise, we build products to withstand demanding workshop and industrial conditions, with flexibility in dimensions, configurations, materials and finishes.',
                'considerations' => [
                    'Structural strength and load capacity',
                    'Functionality and accessibility',
                    'Durability',
                    'Efficient use of workspace',
                    'Dimensions, configurations, materials and finishes',
                ],
                'products' => [
                    [
                        'slug' => 'heavy-duty-industrial-workbenches',
                        'name' => 'Heavy-Duty Industrial Workbenches',
                        'image' => $img('service/service-5b.jpg'),
                        'short' => 'Heavy-duty industrial workbenches built to withstand demanding workshop and industrial conditions.',
                        'about' => [
                            'Blacksmith Engineering designs and manufactures heavy-duty industrial workbenches that provide a strong, stable and practical work surface for workshops and industrial facilities.',
                            'Workbenches can be tailored to your operation, with flexibility in dimensions, configurations, materials and finishes.',
                        ],
                    ],
                    [
                        'slug' => 'industrial-toolboxes',
                        'name' => 'Industrial Toolboxes',
                        'image' => $img('chose/chose-img-2b.jpg'),
                        'short' => 'Robust industrial toolboxes designed to keep tools secure, organised and ready for work.',
                        'about' => [
                            'Our industrial toolboxes are built to store and protect tools in demanding workshop and site conditions.',
                            'Each toolbox can be tailored to suit specific operational requirements, with durability and accessibility in mind.',
                        ],
                    ],
                    [
                        'slug' => 'mobile-tool-trolleys',
                        'name' => 'Mobile Tool Trolleys',
                        'image' => $img('about/about-img-2b.jpg'),
                        'short' => 'Mobile tool trolleys that keep tools organised and bring them to where the work is done.',
                        'about' => [
                            'Blacksmith Engineering manufactures mobile tool trolleys that keep tools organised and easy to move around the workshop or work area.',
                            'Trolleys can be configured to suit your tools and workflow, with careful consideration given to load capacity, functionality and accessibility.',
                        ],
                    ],
                    [
                        'slug' => 'equipment-storage-boxes',
                        'name' => 'Equipment Storage Boxes',
                        'image' => $img('case/case-5b.jpg'),
                        'short' => 'Durable equipment storage boxes for the safe storage and protection of tools and equipment.',
                        'about' => [
                            'Our equipment storage boxes provide secure, durable storage for tools and equipment in workshops, yards and operational environments.',
                            'Boxes can be tailored in dimensions, configuration, materials and finish to suit the equipment you need to store.',
                        ],
                    ],
                    [
                        'slug' => 'heavy-duty-stacking-frames',
                        'name' => 'Heavy-Duty Stacking Frames',
                        'image' => $img('case/project-12d.jpg'),
                        'short' => 'Heavy-duty stacking frames for safe, space-efficient storage and material handling.',
                        'about' => [
                            'Blacksmith Engineering designs and manufactures heavy-duty stacking frames that allow materials and components to be stored and handled safely while making efficient use of space.',
                            'Each frame is built to suit its intended loads and handling methods, with structural strength and durability at the core of the design.',
                        ],
                    ],
                    [
                        'slug' => 'customised-storage-solutions',
                        'name' => 'Customised Storage Solutions',
                        'image' => $img('service/service-4b.jpg'),
                        'short' => 'Purpose-designed storage and material handling solutions tailored to your operation.',
                        'about' => [
                            'Where standard products are not the right fit, we develop customised storage solutions designed around your workspace, equipment and processes.',
                            'From individual workshop equipment to purpose-designed storage and material handling systems, each solution combines practical functionality with engineering integrity and quality manufacturing.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'lifting-and-material-handling',
                'name' => 'Engineered Lifting & Material Handling Solutions',
                'image' => $img('chose/chose-video-bg-1.jpg'),
                'paragraphs' => [
                    'At Blacksmith Engineering, we design and manufacture engineered lifting and material handling solutions to support the safe and efficient movement, positioning and handling of heavy equipment, machinery and industrial components.',
                    'Our capabilities include custom lifting frames, lifting beams, spreader beams, lifting attachments, equipment handling frames and specialised material handling structures, developed to suit specific lifting applications and operational requirements.',
                    'Every lifting solution is engineered with careful consideration of its intended working load, load distribution, lifting configurations, structural integrity, stability and applicable service conditions. Using advanced 3D modelling and structural simulation capabilities, we assess designs under defined loading conditions to verify their suitability for the intended application.',
                    'Our engineering approach considers relevant Australian Standards, applicable regulatory requirements and industry guidelines, with appropriate design verification, engineering calculations and certification provided where required.',
                    'From concept development and engineering through to fabrication, inspection and final delivery, Blacksmith provides integrated solutions tailored to the specific demands of each project.',
                ],
                'tagline' => 'Engineered for the load. Designed for control. Built for dependable lifting performance.',
                'engineering' => 'Our engineering approach considers relevant Australian Standards, applicable regulatory requirements and industry guidelines. Using advanced 3D modelling and structural simulation, we assess designs under defined loading conditions, with design verification, engineering calculations and certification provided where required.',
                'considerations' => [
                    'Intended working load',
                    'Load distribution and lifting configurations',
                    'Structural integrity and stability',
                    'Applicable service conditions',
                ],
                'products' => [
                    [
                        'slug' => 'custom-lifting-frames',
                        'name' => 'Custom Lifting Frames',
                        'image' => $img('chose/chose-video-bg-1.jpg'),
                        'short' => 'Custom lifting frames engineered for the safe lifting and positioning of heavy equipment and industrial components.',
                        'about' => [
                            'Blacksmith Engineering designs and manufactures custom lifting frames to support the safe and efficient lifting, movement and positioning of heavy equipment, machinery and industrial components.',
                            'Each lifting frame is developed for its specific lifting application, with careful consideration of the load being lifted and how it will be handled.',
                        ],
                    ],
                    [
                        'slug' => 'lifting-beams',
                        'name' => 'Lifting Beams',
                        'image' => $img('case/case-3a.jpg'),
                        'short' => 'Engineered lifting beams for safe, controlled lifting of heavy loads.',
                        'about' => [
                            'Our lifting beams are designed and manufactured to support the controlled lifting of heavy equipment, machinery and industrial components.',
                            'Each beam is engineered to suit its intended working load and lifting configuration, giving you dependable performance on every lift.',
                        ],
                    ],
                    [
                        'slug' => 'spreader-beams',
                        'name' => 'Spreader Beams',
                        'image' => $img('case/project-16d.jpg'),
                        'short' => 'Engineered spreader beams for balanced, controlled lifting of heavy loads.',
                        'about' => [
                            'Blacksmith Engineering designs and manufactures spreader beams that help distribute lifting loads and keep heavy loads stable and controlled during lifting.',
                            'Each spreader beam is engineered around its intended working load, load distribution and lifting configuration.',
                        ],
                    ],
                    [
                        'slug' => 'lifting-attachments',
                        'name' => 'Lifting Attachments',
                        'image' => $img('case/project-15d.jpg'),
                        'short' => 'Engineered lifting attachments developed to suit specific lifting applications and operational requirements.',
                        'about' => [
                            'Our lifting attachments are developed to suit specific lifting applications and operational requirements, supporting the safe handling of heavy equipment and industrial components.',
                            'Each attachment is engineered with careful consideration of its working load, structural integrity and applicable service conditions.',
                        ],
                    ],
                    [
                        'slug' => 'equipment-handling-frames',
                        'name' => 'Equipment Handling Frames',
                        'image' => $img('case/project-11d.jpg'),
                        'short' => 'Engineered equipment handling frames for the safe movement and positioning of machinery and equipment.',
                        'about' => [
                            'Blacksmith Engineering manufactures equipment handling frames that support the safe and efficient movement, positioning and handling of heavy equipment and machinery.',
                            'Frames are developed to suit the specific equipment and handling requirements of each project.',
                        ],
                    ],
                    [
                        'slug' => 'specialised-material-handling-structures',
                        'name' => 'Specialised Material Handling Structures',
                        'image' => $img('service/service-15d.jpg'),
                        'short' => 'Specialised material handling structures engineered for the specific demands of each project.',
                        'about' => [
                            'For applications where standard handling equipment is not suitable, we design and manufacture specialised material handling structures tailored to the task.',
                            'Each structure is engineered around its loads, lifting configurations and service conditions, and delivered as an integrated solution from concept through to final delivery.',
                        ],
                    ],
                ],
            ],
        ];
    }
}
