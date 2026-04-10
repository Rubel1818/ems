<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Section;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing sections
        Section::query()->delete();

        $sections = [
            [
                'section_name_bn' => 'মন্ত্রিসভা ও রিপোর্ট',
                'section_name_en' => 'Cabinet and Report',
                'children' => [
                    [
                        'section_name_bn' => 'মন্ত্রিসভা',
                        'section_name_en' => 'Cabinet',
                        'children' => [
                            [
                                'section_name_bn' => 'মন্ত্রিসভা-বৈঠক (সুপারনিউমারারি)',
                                'section_name_en' => 'Cabinet Meeting (Supernumerary)',
                            ],
                            [
                                'section_name_bn' => 'মন্ত্রিসভার সিদ্ধান্ত বাস্তবায়ন পরিবীক্ষণ (সুপারনিউমারারি)',
                                'section_name_en' => 'Cabinet Decision Implementation Monitoring (Supernumerary)',
                            ],
                            [
                                'section_name_bn' => 'মন্ত্রিসভার সিদ্ধান্ত বাস্তবায়ন সমন্বয় (সুপারনিউমারারি)',
                                'section_name_en' => 'Cabinet Decision Implementation Coordination (Supernumerary)',
                            ],
                        ]
                    ],
                    [
                        'section_name_bn' => 'রিপোর্ট ও রেকর্ড',
                        'section_name_en' => 'Report and Record',
                        'children' => [
                            [
                                'section_name_bn' => 'রিপোর্ট (সুপারনিউমারারি)',
                                'section_name_en' => 'Report (Supernumerary)',
                            ],
                            [
                                'section_name_bn' => 'রেকর্ড (সুপারনিউমারারি)',
                                'section_name_en' => 'Record (Supernumerary)',
                            ],
                        ]
                    ],
                ]
            ],
            [
                'section_name_bn' => 'প্রশাসন ও বিধি',
                'section_name_en' => 'Administration and Rules',
                'children' => [
                    [
                        'section_name_bn' => 'প্রশাসন',
                        'section_name_en' => 'Administration',
                        'children' => [
                            ['section_name_bn' => 'সংস্থাপন (সুপারনিউমারারি)', 'section_name_en' => 'Establishment (Supernumerary)'],
                            ['section_name_bn' => 'সাধারণ সেবা-১ (সুপারনিউমারারি)', 'section_name_en' => 'General Service-1 (Supernumerary)'],
                            ['section_name_bn' => 'সাধারণ সেবা-২ (সুপারনিউমারারি)', 'section_name_en' => 'General Service-2 (Supernumerary)'],
                            ['section_name_bn' => 'সাধারণ (সুপারনিউমারারি)', 'section_name_en' => 'General (Supernumerary)'],
                            ['section_name_bn' => 'প্রশাসন ও শৃঙ্খলা', 'section_name_en' => 'Administration and Discipline'],
                            ['section_name_bn' => 'কেন্দ্রীয় পত্র গ্রহণ ও অভিযোগ', 'section_name_en' => 'Central Letter Reception and Complaint'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'বিধি ও সেবা',
                        'section_name_en' => 'Rules and Service',
                        'children' => [
                            ['section_name_bn' => 'বিধি (সুপারনিউমারারি)', 'section_name_en' => 'Rules (Supernumerary)'],
                            ['section_name_bn' => 'সরকার গঠন ও রাষ্ট্রাচার (সুপারনিউমারারি)', 'section_name_en' => 'Government Formation and State Structure (Supernumerary)'],
                            ['section_name_bn' => 'মন্ত্রিসেবা', 'section_name_en' => 'Minister Service'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'পরিকল্পনা ও বাজেট',
                        'section_name_en' => 'Planning and Budget',
                        'children' => [
                            ['section_name_bn' => 'পরিকল্পনা ও বাজেট শাখা', 'section_name_en' => 'Planning and Budget Branch'],
                            ['section_name_bn' => 'হিসাব শাখা', 'section_name_en' => 'Accounts Branch'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'তোশাখানা ইউনিট ও তোশাখানা জাদুঘর',
                        'section_name_en' => 'Toshakhana Unit and Toshakhana Museum',
                        'children' => [
                            ['section_name_bn' => 'তোশাখানা জাদুঘর শাখা', 'section_name_en' => 'Toshakhana Museum Branch'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'আইসিটি সেল',
                        'section_name_en' => 'ICT Cell',
                        'children' => [
                            ['section_name_bn' => 'আইসিটি সেল শাখা', 'section_name_en' => 'ICT Cell Branch'],
                        ]
                    ],
                ]
            ],
            [
                'section_name_bn' => 'জেলা ও মাঠ প্রশাসন',
                'section_name_en' => 'District and Field Administration',
                'children' => [
                    [
                        'section_name_bn' => 'জেলা ও মাঠ প্রশাসন অধিশাখা',
                        'section_name_en' => 'District and Field Administration Sub-Branch',
                        'children' => [
                            ['section_name_bn' => 'মাঠ প্রশাসন সংস্থাপন (সুপারনিউমারারি)', 'section_name_en' => 'Field Administration Establishment (Supernumerary)'],
                            ['section_name_bn' => 'মাঠ প্রশাসন সমন্বয় (সুপারনিউমারারি)', 'section_name_en' => 'Field Administration Coordination (Supernumerary)'],
                            ['section_name_bn' => 'মাঠ প্রশাসন শৃঙ্খলা (সুপারনিউমারারি)', 'section_name_en' => 'Field Administration Discipline (Supernumerary)'],
                            ['section_name_bn' => 'মাঠ প্রশাসন সংযোগ (সুপারনিউমারারি)', 'section_name_en' => 'Field Administration Liaison (Supernumerary)'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'জেলা ম্যাজিস্ট্রেসি',
                        'section_name_en' => 'District Magistracy',
                        'children' => [
                            ['section_name_bn' => 'জেলা ম্যাজিস্ট্রেসি নীতি', 'section_name_en' => 'District Magistracy Policy'],
                            ['section_name_bn' => 'জেলা ম্যাজিস্ট্রেসি পরিবীক্ষণ (সুপারনিউমারারি)', 'section_name_en' => 'District Magistracy Monitoring (Supernumerary)'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'মাঠ প্রশাসন পরিবীক্ষণ ও মূল্যায়ন',
                        'section_name_en' => 'Field Administration Monitoring and Evaluation',
                        'children' => [
                            ['section_name_bn' => 'উন্নয়ন কার্যক্রম পরিবীক্ষণ', 'section_name_en' => 'Development Activities Monitoring'],
                            ['section_name_bn' => 'ভূমি রাজস্ব ও ভূমি ব্যবস্থাপনা কার্যক্রম', 'section_name_en' => 'Land Revenue and Land Management Activities'],
                            ['section_name_bn' => 'আইন-শৃঙ্খলা কার্যক্রম পরিবীক্ষণ', 'section_name_en' => 'Law and Order Activities Monitoring'],
                            ['section_name_bn' => 'বিভাগীয় প্রশাসন কর্মসম্পাদন ব্যবস্থাপনা', 'section_name_en' => 'Divisional Administration Performance Management'],
                            ['section_name_bn' => 'জেলা প্রশাসন কর্মসম্পাদন ব্যবস্থাপনা', 'section_name_en' => 'District Administration Performance Management'],
                        ]
                    ],
                ]
            ],
            [
                'section_name_bn' => 'কমিটি ও অর্থনৈতিক',
                'section_name_en' => 'Committee and Economic',
                'children' => [
                    [
                        'section_name_bn' => 'কমিটি ও অর্থনৈতিক অধিশাখা',
                        'section_name_en' => 'Committee and Economic Sub-Branch',
                        'children' => [
                            ['section_name_bn' => 'কমিটি বিষয়ক', 'section_name_en' => 'Committee Affairs'],
                            ['section_name_bn' => 'ক্রয় ও অর্থনৈতিক (সুপারনিউমারারি)', 'section_name_en' => 'Procurement and Economic (Supernumerary)'],
                        ]
                    ],
                ]
            ],
            [
                'section_name_bn' => 'সমন্বয় (সমন্বয় ও সংস্কার ইউনিটভুক্ত)',
                'section_name_en' => 'Coordination (Under Coordination and Reform Unit)',
                'children' => [
                    [
                        'section_name_bn' => 'নিকার',
                        'section_name_en' => 'NICAR',
                        'children' => [
                            ['section_name_bn' => 'নিকার-১', 'section_name_en' => 'NICAR-1'],

                            ['section_name_bn' => 'নিকার-২', 'section_name_en' => 'NICAR-2'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'প্রশাসনিক উন্নয়ন ও সমন্বয়',
                        'section_name_en' => 'Administrative Development and Coordination',
                        'children' => [
                            ['section_name_bn' => 'প্রশাসনিক উন্নয়ন ও সমন্বয়-১ (সুপারনিউমারারি)', 'section_name_en' => 'Administrative Development and Coordination-1 (Supernumerary)'],
                            ['section_name_bn' => 'প্রশাসনিক উন্নয়ন ও সমন্বয়-২', 'section_name_en' => 'Administrative Development and Coordination-2'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'সিভিল রেজিস্ট্রেশন ও সামাজিক নিরাপত্তা',
                        'section_name_en' => 'Civil Registration and Social Security',
                        'children' => [
                            ['section_name_bn' => 'সিভিল রেজিস্ট্রেশন (সুপারনিউমারারি)', 'section_name_en' => 'Civil Registration (Supernumerary)'],
                            ['section_name_bn' => 'সামাজিক নিরাপত্তা (সুপারনিউমারারি)', 'section_name_en' => 'Social Security (Supernumerary)'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'উন্নয়ন অভিলক্ষ বাস্তবায়ন ও সমন্বয়',
                        'section_name_en' => 'Development Goals Implementation and Coordination',
                        'children' => [
                            ['section_name_bn' => 'উন্নয়ন অভিলক্ষ বাস্তবায়ন (সুপারনিউমারারি)', 'section_name_en' => 'Development Goals Implementation (Supernumerary)'],
                            ['section_name_bn' => 'উন্নয়ন অভিলক্ষ সমন্বয় ও আন্তঃমন্ত্রণালয় দ্বন্দ্ব নিরসন (সুপারনিউমারারি)', 'section_name_en' => 'Development Goals Coordination and Inter-Ministerial Conflict Resolution (Supernumerary)'],
                        ]
                    ],
                ]
            ],
            [
                'section_name_bn' => 'সংস্কার (সমন্বয় ও সংস্কার ইউনিটভুক্ত)',
                'section_name_en' => 'Reform (Under Coordination and Reform Unit)',
                'children' => [
                    [
                        'section_name_bn' => 'কর্মসম্পাদন নীতি ও মূল্যায়ন',
                        'section_name_en' => 'Performance Policy and Evaluation',
                        'children' => [
                            ['section_name_bn' => 'কর্মসম্পাদন ব্যবস্থাপনা (নীতি ও সমন্বয়)', 'section_name_en' => 'Performance Management (Policy and Coordination)'],
                            ['section_name_bn' => 'কর্মসম্পাদন ব্যবস্থাপনা (মূল্যায়ন)', 'section_name_en' => 'Performance Management (Evaluation)'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'কর্মসম্পাদন বাস্তবায়ন পরিবীক্ষণ',
                        'section_name_en' => 'Performance Implementation Monitoring',
                        'children' => [
                            ['section_name_bn' => 'কর্মসম্পাদন ব্যবস্থাপনা (বাস্তবায়ন পরিবীক্ষণ-১)', 'section_name_en' => 'Performance Management (Implementation Monitoring-1)'],
                            ['section_name_bn' => 'কর্মসম্পাদন ব্যবস্থাপনা (বাস্তবায়ন পরিবীক্ষণ-২)', 'section_name_en' => 'Performance Management (Implementation Monitoring-2)'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'প্রশাসনিক সংস্কার',
                        'section_name_en' => 'Administrative Reform',
                        'children' => [
                            ['section_name_bn' => 'শুদ্ধাচার', 'section_name_en' => 'Integrity'],
                            ['section_name_bn' => 'তথ্য অধিকার', 'section_name_en' => 'Right to Information'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'প্রকল্প ও গবেষণা',
                        'section_name_en' => 'Project and Research',
                        'children' => [
                            ['section_name_bn' => 'প্রকল্প', 'section_name_en' => 'Project'],
                            ['section_name_bn' => 'গবেষণা', 'section_name_en' => 'Research'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'সুশাসন ও অভিযোগ ব্যবস্থাপনা',
                        'section_name_en' => 'Good Governance and Grievance Management',
                        'children' => [
                            ['section_name_bn' => 'সুশাসন', 'section_name_en' => 'Good Governance'],
                            ['section_name_bn' => 'অভিযোগ ব্যবস্থাপনা', 'section_name_en' => 'Grievance Management'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'ই-গভর্নেন্স',
                        'section_name_en' => 'E-Governance',
                        'children' => [
                            ['section_name_bn' => 'ই-গভর্নেন্স-১', 'section_name_en' => 'E-Governance-1'],
                            ['section_name_bn' => 'ই-গভর্নেন্স-২', 'section_name_en' => 'E-Governance-2'],
                        ]
                    ],
                ]
            ],
            [
                'section_name_bn' => 'আইন',
                'section_name_en' => 'Law',
                'children' => [
                    [
                        'section_name_bn' => 'আইন-১ অধিশাখা',
                        'section_name_en' => 'Law-1 Sub-Branch',
                        'children' => [
                            ['section_name_bn' => 'আইন-১', 'section_name_en' => 'Law-1'],
                            ['section_name_bn' => 'আইন-২', 'section_name_en' => 'Law-2'],
                        ]
                    ],
                    [
                        'section_name_bn' => 'আইন-২ অধিশাখা',
                        'section_name_en' => 'Law-2 Sub-Branch',
                        'children' => [
                            ['section_name_bn' => 'আইন-৩', 'section_name_en' => 'Law-3'],
                            ['section_name_bn' => 'আইন-৪', 'section_name_en' => 'Law-4'],
                        ]
                    ],
                ]
            ],
            [
                'section_name_bn' => 'জাতীয় নিরাপত্তা সংক্রান্ত সেল',
                'section_name_en' => 'National Security Cell',
                'children' => [
                    [
                        'section_name_bn' => 'সেবা',
                        'section_name_en' => 'Service',
                        'children' => [
                            [
                                'section_name_bn' => 'জাতীয় নিরাপত্তা সংক্রান্ত সেল,শাখা',
                                'section_name_en' => 'National Security Cell, Branch',
                            ],
                        ]
                    ],
                ]
            ],
        ];

        $this->createSections($sections);
    }

    private function createSections($sections, $parentId = null)
    {
        foreach ($sections as $sectionData) {
            $children = $sectionData['children'] ?? [];
            unset($sectionData['children']);

            $sectionData['parent_id'] = $parentId;
            $section = Section::create($sectionData);

            if (!empty($children)) {
                $this->createSections($children, $section->id);
            }
        }
    }
}
