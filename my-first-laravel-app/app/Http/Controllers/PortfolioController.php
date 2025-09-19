<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller

{

    public function index()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'Danred Pena',

            'title' => 'Graphic Designer',

            'email' => 'penadanred@gmail.com',

            'phone' => '09708469648',

            'location' => 'PH, Manila',

            'bio' => 'Passionate photoshop with NCIII certificate...',

            'profile_image' => 'https://lh3.googleusercontent.com/a/ACg8ocIWHFL62FfGNPtP663Uom1lzRCnJ0EBGhJK5crVSxjo-tGdBnI=s288-c-no',

            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],

            'projects' =>  ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],// Project data

            'experience' =>  ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'], // Experience data

            'education' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'], // Education data

            'social_links' =>  ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'], // Social media links

        ];

        return view('portfolio.index', compact('portfolio'));

    }

}