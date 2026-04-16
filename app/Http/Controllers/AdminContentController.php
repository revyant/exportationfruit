<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use Illuminate\Http\Request;

class AdminContentController extends Controller
{
    private function getContents()
    {
        return SiteContent::pluck('value', 'key');
    }

    private function saveContent(Request $request, array $imageFields = [])
    {
        foreach ($imageFields as $image) {
            if ($request->hasFile($image)) {
                $path = $request->file($image)->store('site-content', 'public');

                SiteContent::updateOrCreate(
                    ['key' => $image],
                    ['value' => $path]
                );
            }
        }

        $data = $request->except(array_merge(['_token'], $imageFields));

        foreach ($data as $key => $value) {
            SiteContent::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }

    // HOME
    public function editHome()
    {
        $contents = $this->getContents();
        return view('pages.admin.content.home', compact('contents'));
    }

    public function updateHome(Request $request)
    {
        $this->saveContent($request, [
            'home_hero_image',
            'about_image',
            'product_card_1_image',
            'product_card_2_image',
            'product_card_3_image',
            'gallery_image_1',
            'gallery_image_2',
            'gallery_image_3',
        ]);

        return back()->with('success', 'Home content updated successfully.');
    }

    // ABOUT
    public function editAbout()
    {
        $contents = $this->getContents();
        return view('pages.admin.content.about', compact('contents'));
    }

    public function updateAbout(Request $request)
    {
        $this->saveContent($request, [
            'about_approach_image',
            'about_market_image',
        ]);

        return back()->with('success', 'About content updated successfully.');
    }

    // PRODUCTS
    public function editProducts()
    {
        $contents = $this->getContents();
        return view('pages.admin.content.products', compact('contents'));
    }

    public function updateProducts(Request $request)
    {
        $this->saveContent($request, [
            'products_hero_image',
            'products_cat_1_image',
            'products_cat_2_image',
            'products_cat_3_image',
        ]);

        return back()->with('success', 'Products content updated successfully.');
    }

    // CONTACT
    public function editContact()
    {
        $contents = $this->getContents();
        return view('pages.admin.content.contact', compact('contents'));
    }

    public function updateContact(Request $request)
    {
        $this->saveContent($request);

        return back()->with('success', 'Contact content updated successfully.');
    }
}

