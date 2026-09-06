<?php

namespace App\Enum;

enum HeaderItem: string
{
    case Home = 'home';
    case OurCats = 'our-cats';
    case About = 'about';
    case Contact = 'contact';
    case Admin = 'admin';
    case Donate = 'dona';
    case Login = 'login';
}