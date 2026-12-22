@extends('layouts.index')

@section('title', 'SorvaRent - Location de logements au Maroc')
@section('meta')
    <meta name="description" content="Trouvez votre prochain logement au Maroc avec SorvaRent. Explorez des appartements, maisons et studios à louer et contactez facilement les annonceurs.">
    <link rel="canonical" href="https://sorvarent.ma/">

    <meta property="og:type" content="website">
    <meta property="og:title" content="SorvaRent - Location de logements au Maroc">
    <meta property="og:description" content="Trouvez votre prochain logement au Maroc avec SorvaRent. Explorez des appartements, maisons et studios à louer et contactez facilement les annonceurs.">
    <meta property="og:url" content="https://sorvarent.ma/">
    <meta property="og:image" content="https://sorvarent.ma/images/about.png">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="SorvaRent - Location de logements au Maroc">
    <meta name="twitter:description" content="Trouvez votre prochain logement au Maroc avec SorvaRent. Explorez des appartements, maisons et studios à louer et contactez facilement les annonceurs.">
    <meta name="twitter:image" content="https://sorvarent.ma/images/about.png">
@endsection

@section('content')
    @include('home.home')
@endsection
