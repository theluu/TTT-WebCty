<?php

use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LegacyContentSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->seed([DatabaseSeeder::class, LegacyContentSeeder::class]);
});

it('redirects old article URLs to the Vietnamese post', function () {
    $this->get('/tin-tuc/75/gia-cong-phan-mem-tai-viet-nam.html')
        ->assertStatus(301)->assertRedirect('/vi/news/gia-cong-phan-mem-tai-viet-nam');
});

it('redirects old section URLs to the matching new pages', function (string $old, string $new) {
    $this->get($old)->assertStatus(301)->assertRedirect($new);
})->with([
    ['/lienhe', '/vi/contact'],
    ['/tuyen-dung/36/tuyen-dung.html', '/vi/careers'],
    ['/loai-tin/50/tin-tuc-cong-nghe.html', '/vi/news'],
    ['/loai-tin/51/chia-se-kien-thuc.html?page=2', '/vi/news'],
    ['/loai-tin/28/gia-tri-cot-loi.html', '/vi/about-us'],
    ['/loai-tin/13/gia-cong-phan-mem.html', '/vi/services'],
    ['/loai-tin/40/thu-vien-so.html', '/vi/products/3t-elib-digital-library'],
    ['/tin-tuc/999/khong-ton-tai.html', '/vi/news'],
    ['/tin-tuc/83/tuyen-dung-digital-marketing.html', '/vi/careers'],
]);
