<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpazilaSeeder extends Seeder
{
    public function run()
    {
        // ডেমো ডাটা: এখানে district_id অবশ্যই আপনার districts টেবিলের ID এর সাথে মিলতে হবে
        $upazilas = [
            // ঢাকা জেলার উপজেলা (ধরি ঢাকা জেলা ID = 1)
            ['district_id' => 1, 'name_bn' => 'সাভার', 'name_en' => 'Savar'],
            ['district_id' => 1, 'name_bn' => 'ধামরাই', 'name_en' => 'Dhamrai'],
            ['district_id' => 1, 'name_bn' => 'কেরানীগঞ্জ', 'name_en' => 'Keraniganj'],
            ['district_id' => 1, 'name_bn' => 'নবাবগঞ্জ', 'name_en' => 'Nawabganj'],
            ['district_id' => 1, 'name_bn' => 'দোহার', 'name_en' => 'Dohar'],

            // গাজীপুর জেলার উপজেলা (ধরি গাজীপুর জেলা ID = 2)
            ['district_id' => 2, 'name_bn' => 'গাজীপুর সদর', 'name_en' => 'Gazipur Sadar'],
            ['district_id' => 2, 'name_bn' => 'কালিয়াকৈর', 'name_en' => 'Kaliakair'],
            ['district_id' => 2, 'name_bn' => 'কালীগঞ্জ', 'name_en' => 'Kaliganj'],
            ['district_id' => 2, 'name_bn' => 'কাপাসিয়া', 'name_en' => 'Kapasia'],
            ['district_id' => 2, 'name_bn' => 'শ্রীপুর', 'name_en' => 'Sreepur'],
            //নারায়ণগঞ্জ জেলার উপজেলা (ধরি নারায়ণগঞ্জ জেলা ID = 3)
            ['district_id' => 3, 'name_bn' => 'নারায়ণগঞ্জ সদর', 'name_en' => 'Narayanganj Sadar'],
            ['district_id' => 3, 'name_bn' => 'আড়াইহাজার', 'name_en' => 'Araihazar'],
            ['district_id' => 3, 'name_bn' => 'বন্দর', 'name_en' => 'Bandar'],
            ['district_id' => 3, 'name_bn' => 'রূপগঞ্জ', 'name_en' => 'Rupganj'],
            ['district_id' => 3, 'name_bn' => 'সোনারগাঁও', 'name_en' => 'Sonargaon'],
            // নরসিংদী জেলার উপজেলা (ধরি নরসিংদী জেলা ID = 4)
            ['district_id' => 4, 'name_bn' => 'নরসিংদী সদর', 'name_en' => 'Narsingdi Sadar'],
            ['district_id' => 4, 'name_bn' => 'পলাশ', 'name_en' => 'Palash'],
            ['district_id' => 4, 'name_bn' => 'শিবপুর', 'name_en' => 'Shibpur'],
            ['district_id' => 4, 'name_bn' => 'মনোহরদী', 'name_en' => 'Monohardi'],
            ['district_id' => 4, 'name_bn' => 'বেলাবো', 'name_en' => 'Belabo'],
            ['district_id' => 4, 'name_bn' => 'রায়পুরা', 'name_en' => 'Raipura'],
            // মুন্সিগঞ্জ জেলার উপজেলা (ধরি মুন্সিগঞ্জ জেলা ID = 5)
            ['district_id' => 5, 'name_bn' => 'মুন্সিগঞ্জ সদর', 'name_en' => 'Munshiganj Sadar'],
            ['district_id' => 5, 'name_bn' => 'শ্রীনগর', 'name_en' => 'Sreenagar'],
            ['district_id' => 5, 'name_bn' => 'সিরাজদিখান', 'name_en' => 'Sirajdikhan'],
            ['district_id' => 5, 'name_bn' => 'লৌহজং', 'name_en' => 'Louhajang'],
            ['district_id' => 5, 'name_bn' => 'গজারিয়া', 'name_en' => 'Gazaria'],
            ['district_id' => 5, 'name_bn' => 'টঙ্গীবাড়ী', 'name_en' => 'Tongibari'],
            // মানিকগঞ্জ জেলার উপজেলা (ধরি মানিকগঞ্জ জেলা ID = 6)
            ['district_id' => 6, 'name_bn' => 'মানিকগঞ্জ সদর', 'name_en' => 'Manikganj Sadar'],
            ['district_id' => 6, 'name_bn' => 'সিঙ্গাইর', 'name_en' => 'Singair'],
            ['district_id' => 6, 'name_bn' => 'সাটুরিয়া', 'name_en' => 'Saturia'],
            ['district_id' => 6, 'name_bn' => 'হরিরামপুর', 'name_en' => 'Harirampur'],
            ['district_id' => 6, 'name_bn' => 'ঘিওর', 'name_en' => 'Ghior'],
            ['district_id' => 6, 'name_bn' => 'শিবালয়', 'name_en' => 'Shibalaya'],
            ['district_id' => 6, 'name_bn' => 'দৌলতপুর', 'name_en' => 'Daulatpur'],
            // টাঙ্গাইল জেলার উপজেলা (ধরি টাঙ্গাইল জেলা ID = 7)
            ['district_id' => 7, 'name_bn' => 'টাঙ্গাইল সদর', 'name_en' => 'Tangail Sadar'],
            ['district_id' => 7, 'name_bn' => 'সখিপুর', 'name_en' => 'Sakhipur'],
            ['district_id' => 7, 'name_bn' => 'বাসাইল', 'name_en' => 'Basail'],
            ['district_id' => 7, 'name_bn' => 'মধুপুর', 'name_en' => 'Madhupur'],
            ['district_id' => 7, 'name_bn' => 'ঘাটাইল', 'name_en' => 'Ghatail'],
            ['district_id' => 7, 'name_bn' => 'কালিহাতী', 'name_en' => 'Kalihati'],
            ['district_id' => 7, 'name_bn' => 'নাগরপুর', 'name_en' => 'Nagarpur'],
            ['district_id' => 7, 'name_bn' => 'মির্জাপুর', 'name_en' => 'Mirzapur'],
            ['district_id' => 7, 'name_bn' => 'দেলদুয়ার', 'name_en' => 'Delduar'],
            ['district_id' => 7, 'name_bn' => 'ভূঞাপুর', 'name_en' => 'Bhuapur'],
            ['district_id' => 7, 'name_bn' => 'ধনবাড়ী', 'name_en' => 'Dhanbari'],
            ['district_id' => 7, 'name_bn' => 'গোপালপুর', 'name_en' => 'Gopalpur'],
            // কিশোরগঞ্জ জেলার উপজেলা (ধরি কিশোরগঞ্জ জেলা ID = 8)
            ['district_id' => 8, 'name_bn' => 'কিশোরগঞ্জ সদর', 'name_en' => 'Kishoreganj Sadar'],
            ['district_id' => 8, 'name_bn' => 'বাজিতপুর', 'name_en' => 'Bajitpur'],
            ['district_id' => 8, 'name_bn' => 'ভৈরব', 'name_en' => 'Bhairab'],
            ['district_id' => 8, 'name_bn' => 'করিমগঞ্জ', 'name_en' => 'Karimganj'],
            ['district_id' => 8, 'name_bn' => 'কটিয়াদি', 'name_en' => 'Katiadi'],
            ['district_id' => 8, 'name_bn' => 'কুলিয়ারচর', 'name_en' => 'Kuliarchar'],
            ['district_id' => 8, 'name_bn' => 'মিঠামইন', 'name_en' => 'Mithamain'],
            ['district_id' => 8, 'name_bn' => 'নিকলী', 'name_en' => 'Nikli'],
            ['district_id' => 8, 'name_bn' => 'অষ্টগ্রাম', 'name_en' => 'Austagram'],
            ['district_id' => 8, 'name_bn' => 'ইটনা', 'name_en' => 'Itna'],
            ['district_id' => 8, 'name_bn' => 'তাড়াইল', 'name_en' => 'Tarail'],
            ['district_id' => 8, 'name_bn' => 'হোসেনপুর', 'name_en' => 'Hossainpur'],
            ['district_id' => 8, 'name_bn' => 'পাকুন্দিয়া', 'name_en' => 'Pakundia'],

            // চট্টগ্রাম জেলার উপজেলা (ধরি চট্টগ্রাম জেলা ID = 3)

            ['district_id' => 9, 'name_bn' => 'চট্টগ্রাম সদর', 'name_en' => 'Chattogram Sadar'],
            ['district_id' => 9, 'name_bn' => 'আনোয়ারা', 'name_en' => 'Anwara'],
            ['district_id' => 9, 'name_bn' => 'বাঁশখালী', 'name_en' => 'Banshkhali'],
            ['district_id' => 9, 'name_bn' => 'বোয়ালখালী', 'name_en' => 'Boalkhali'],
            ['district_id' => 9, 'name_bn' => 'চন্দনাইশ', 'name_en' => 'Chandanaish'],
            ['district_id' => 9, 'name_bn' => 'ফটিকছড়ি', 'name_en' => 'Fatikchhari'],
            ['district_id' => 9, 'name_bn' => 'হাটহাজারী', 'name_en' => 'Hathazari'],
            ['district_id' => 9, 'name_bn' => 'লোহাগাড়া', 'name_en' => 'Lohagara'],
            ['district_id' => 9, 'name_bn' => 'মীরসরাই', 'name_en' => 'Mirsharai'],
            ['district_id' => 9, 'name_bn' => 'পটিয়া', 'name_en' => 'Patiya'],
            ['district_id' => 9, 'name_bn' => 'রাউজান', 'name_en' => 'Raozan'],
            ['district_id' => 9, 'name_bn' => 'রাঙ্গুনিয়া', 'name_en' => 'Rangunia'],
            ['district_id' => 9, 'name_bn' => 'সন্দ্বীপ', 'name_en' => 'Sandwip'],
            ['district_id' => 9, 'name_bn' => 'সাতকানিয়া', 'name_en' => 'Satkania'],
            ['district_id' => 9, 'name_bn' => 'সীতাকুণ্ড', 'name_en' => 'Sitakunda'],
            ['district_id' => 9, 'name_bn' => 'কর্ণফুলী', 'name_en' => 'Karnaphuli'],

            ['district_id' => 10, 'name_bn' => 'কক্সবাজার সদর', 'name_en' => 'Cox\'s Bazar Sadar'],
            ['district_id' => 10, 'name_bn' => 'চকরিয়া', 'name_en' => 'Chakaria'],
            ['district_id' => 10, 'name_bn' => 'কুতুবদিয়া', 'name_en' => 'Kutubdia'],
            ['district_id' => 10, 'name_bn' => 'মহেশখালী', 'name_en' => 'Maheshkhali'],
            ['district_id' => 10, 'name_bn' => 'রামু', 'name_en' => 'Ramu'],
            ['district_id' => 10, 'name_bn' => 'টেকনাফ', 'name_en' => 'Teknaf'],
            ['district_id' => 10, 'name_bn' => 'উখিয়া', 'name_en' => 'Ukhiya'],
            ['district_id' => 10, 'name_bn' => 'পেকুয়া', 'name_en' => 'Pekua'],

            ['district_id' => 11, 'name_bn' => 'কুমিল্লা সদর', 'name_en' => 'Cumilla Sadar'],
            ['district_id' => 11, 'name_bn' => 'বরুড়া', 'name_en' => 'Barura'],
            ['district_id' => 11, 'name_bn' => 'ব্রাহ্মণপাড়া', 'name_en' => 'Brahmanpara'],
            ['district_id' => 11, 'name_bn' => 'চান্দিনা', 'name_en' => 'Chandina'],
            ['district_id' => 11, 'name_bn' => 'চৌদ্দগ্রাম', 'name_en' => 'Chouddagram'],
            ['district_id' => 11, 'name_bn' => 'দাউদকান্দি', 'name_en' => 'Daudkandi'],
            ['district_id' => 11, 'name_bn' => 'দেবিদ্বার', 'name_en' => 'Debidwar'],
            ['district_id' => 11, 'name_bn' => 'হোমনা', 'name_en' => 'Homna'],
            ['district_id' => 11, 'name_bn' => 'লাকসাম', 'name_en' => 'Laksam'],
            ['district_id' => 11, 'name_bn' => 'মনোহরগঞ্জ', 'name_en' => 'Monohorgonj'],
            ['district_id' => 11, 'name_bn' => 'মেঘনা', 'name_en' => 'Meghna'],
            ['district_id' => 11, 'name_bn' => 'মুরাদনগর', 'name_en' => 'Muradnagar'],
            ['district_id' => 11, 'name_bn' => 'নাঙ্গলকোট', 'name_en' => 'Nangalkot'],
            ['district_id' => 11, 'name_bn' => 'তিতাস', 'name_en' => 'Titas'],
            ['district_id' => 11, 'name_bn' => 'বুড়িচং', 'name_en' => 'Burichong'],
            ['district_id' => 11, 'name_bn' => 'আদর্শ সদর', 'name_en' => 'Adarsha Sadar'],

            ['district_id' => 12, 'name_bn' => 'ফেনী সদর', 'name_en' => 'Feni Sadar'],
            ['district_id' => 12, 'name_bn' => 'ছাগলনাইয়া', 'name_en' => 'Chhagalnaiya'],
            ['district_id' => 12, 'name_bn' => 'দাগনভূঞা', 'name_en' => 'Daganbhuiyan'],
            ['district_id' => 12, 'name_bn' => 'পরশুরাম', 'name_en' => 'Parshuram'],
            ['district_id' => 12, 'name_bn' => 'সোনাগাজী', 'name_en' => 'Sonagazi'],
            ['district_id' => 12, 'name_bn' => 'ফুলগাজী', 'name_en' => 'Fulgazi'],

            ['district_id' => 13, 'name_bn' => 'ব্রাহ্মণবাড়িয়া সদর', 'name_en' => 'Brahmanbaria Sadar'],
            ['district_id' => 13, 'name_bn' => 'আশুগঞ্জ', 'name_en' => 'Ashuganj'],
            ['district_id' => 13, 'name_bn' => 'বাঞ্ছারামপুর', 'name_en' => 'Bancharampur'],
            ['district_id' => 13, 'name_bn' => 'বিজয়নগর', 'name_en' => 'Bijoynagar'],
            ['district_id' => 13, 'name_bn' => 'কসবা', 'name_en' => 'Kasba'],
            ['district_id' => 13, 'name_bn' => 'নবীনগর', 'name_en' => 'Nabinagar'],
            ['district_id' => 13, 'name_bn' => 'সরাইল', 'name_en' => 'Sarail'],
            ['district_id' => 13, 'name_bn' => 'আখাউড়া', 'name_en' => 'Akhaura'],

            ['district_id' => 14, 'name_bn' => 'নোয়াখালী সদর', 'name_en' => 'Noakhali Sadar'],
            ['district_id' => 14, 'name_bn' => 'বেগমগঞ্জ', 'name_en' => 'Begumganj'],
            ['district_id' => 14, 'name_bn' => 'চাটখিল', 'name_en' => 'Chatkhil'],
            ['district_id' => 14, 'name_bn' => 'কোম্পানীগঞ্জ', 'name_en' => 'Companiganj'],
            ['district_id' => 14, 'name_bn' => 'হাতিয়া', 'name_en' => 'Hatiya'],
            ['district_id' => 14, 'name_bn' => 'সেনবাগ', 'name_en' => 'Senbag'],
            ['district_id' => 14, 'name_bn' => 'সুবর্ণচর', 'name_en' => 'Subarnachar'],
            ['district_id' => 14, 'name_bn' => 'কবিরহাট', 'name_en' => 'Kabirhat'],
            ['district_id' => 14, 'name_bn' => 'সোনাইমুড়ী', 'name_en' => 'Sonaimuri'],

            ['district_id' => 15, 'name_bn' => 'চাঁদপুর সদর', 'name_en' => 'Chandpur Sadar'],
            ['district_id' => 15, 'name_bn' => 'ফরিদগঞ্জ', 'name_en' => 'Faridganj'],
            ['district_id' => 15, 'name_bn' => 'হাইমচর', 'name_en' => 'Haimchar'],
            ['district_id' => 15, 'name_bn' => 'হাজীগঞ্জ', 'name_en' => 'Hajiganj'],
            ['district_id' => 15, 'name_bn' => 'কচুয়া', 'name_en' => 'Kachua'],
            ['district_id' => 15, 'name_bn' => 'মতলব দক্ষিণ', 'name_en' => 'Matlab Dakshin'],
            ['district_id' => 15, 'name_bn' => 'মতলব উত্তর', 'name_en' => 'Matlab Uttar'],
            ['district_id' => 15, 'name_bn' => 'শাহরাস্তি', 'name_en' => 'Shahrasti'],

            ['district_id' => 16, 'name_bn' => 'লক্ষ্মীপুর সদর', 'name_en' => 'Lakshmipur Sadar'],
            ['district_id' => 16, 'name_bn' => 'রামগঞ্জ', 'name_en' => 'Ramganj'],
            ['district_id' => 16, 'name_bn' => 'রামগতি', 'name_en' => 'Ramgati'],
            ['district_id' => 16, 'name_bn' => 'রায়পুর', 'name_en' => 'Raipur'],
            ['district_id' => 16, 'name_bn' => 'কমলনগর', 'name_en' => 'Kamalnagar'],

            ['district_id' => 17, 'name_bn' => 'খাগড়াছড়ি সদর', 'name_en' => 'Khagrachhari Sadar'],
            ['district_id' => 17, 'name_bn' => 'দিঘীনালা', 'name_en' => 'Dighinala'],
            ['district_id' => 17, 'name_bn' => 'মহালছড়ি', 'name_en' => 'Mahalchhari'],
            ['district_id' => 17, 'name_bn' => 'মানিকছড়ি', 'name_en' => 'Manikchhari'],
            ['district_id' => 17, 'name_bn' => 'মাটিরাঙ্গা', 'name_en' => 'Matiranga'],
            ['district_id' => 17, 'name_bn' => 'পানছড়ি', 'name_en' => 'Panchhari'],
            ['district_id' => 17, 'name_bn' => 'রামগড়', 'name_en' => 'Ramgarh'],
            ['district_id' => 17, 'name_bn' => 'লক্ষীছড়ি', 'name_en' => 'Lakshmichhari'],
            ['district_id' => 17, 'name_bn' => 'গুইমারা', 'name_en' => 'Guimara'],

            ['district_id' => 18, 'name_bn' => 'রাঙামাটি সদর', 'name_en' => 'Rangamati Sadar'],
            ['district_id' => 18, 'name_bn' => 'বাঘাইছড়ি', 'name_en' => 'Baghaichhari'],
            ['district_id' => 18, 'name_bn' => 'বরকল', 'name_en' => 'Barkal'],
            ['district_id' => 18, 'name_bn' => 'কাপ্তাই', 'name_en' => 'Kaptai'],
            ['district_id' => 18, 'name_bn' => 'জুরাছড়ি', 'name_en' => 'Juraichhari'],
            ['district_id' => 18, 'name_bn' => 'লংগদু', 'name_en' => 'Langadu'],
            ['district_id' => 18, 'name_bn' => 'নানিয়ারচর', 'name_en' => 'Naniarchar'],
            ['district_id' => 18, 'name_bn' => 'রাজস্থলী', 'name_en' => 'Rajasthali'],
            ['district_id' => 18, 'name_bn' => 'বিলাইছড়ি', 'name_en' => 'Bilaichhari'],
            ['district_id' => 18, 'name_bn' => 'কাউখালী', 'name_en' => 'Kawkhali'],

            ['district_id' => 19, 'name_bn' => 'বান্দরবান সদর', 'name_en' => 'Bandarban Sadar'],
            ['district_id' => 19, 'name_bn' => 'আলীকদম', 'name_en' => 'Alikadam'],
            ['district_id' => 19, 'name_bn' => 'লামা', 'name_en' => 'Lama'],
            ['district_id' => 19, 'name_bn' => 'নাইক্ষ্যংছড়ি', 'name_en' => 'Naikhongchhari'],
            ['district_id' => 19, 'name_bn' => 'রুমা', 'name_en' => 'Ruma'],
            ['district_id' => 19, 'name_bn' => 'রোয়াংছড়ি', 'name_en' => 'Rowangchhari'],
            ['district_id' => 19, 'name_bn' => 'থানচি', 'name_en' => 'Thanchi'],


        ];

        DB::table('upazila')->insert($upazilas);
    }
}
