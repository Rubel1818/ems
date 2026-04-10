<?php
function bn_date($date)
{
    // যদি তারিখ না থাকে, নাল হয় বা ভুল কোনো ফরম্যাট থাকে
    if (empty($date) || $date == '0000-00-00' || $date == '1970-01-01') {
        return '---'; // তারিখ না থাকলে এটি দেখাবে
    }

    $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

    // strtotime করার আগে নিশ্চিত হওয়া
    $timestamp = strtotime($date);

    // যদি কনভার্ট করতে না পারে বা ভুল তারিখ হয়
    if (!$timestamp || date('Y-m-d', $timestamp) == '1970-01-01') {
        return '---';
    }

    $formatted_date = date('d-m-Y', $timestamp);

    return str_replace($en, $bn, $formatted_date);
}
function bn_num($number)
{
    // যদি নম্বর না থাকে (null বা empty string)
    if ($number === null || $number === '') {
        return '---'; // অথবা আপনি চাইলে শুধু রিটার্ন করতে পারেন: return '';
    }

    $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

    // সংখ্যা রিপ্লেস করা
    return str_replace($en, $bn, $number);
}
