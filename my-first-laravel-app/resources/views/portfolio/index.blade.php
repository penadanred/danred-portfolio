@extends('layouts.portfolio')

@section('title', $portfolio['name'] . ' - Portfolio')

@section('content')

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <img src="{{ $portfolio['profile_image'] }}" alt="{{ $portfolio['name'] }}" class="profile-img">
        
        <h1 class="display-4 mb-3">{{ $portfolio['name'] }}</h1>
        <h3 class="mb-4">{{ $portfolio['title'] }}</h3>
        <p class="lead mb-4">{{ $portfolio['bio'] }}</p>
    </div>
</section>

<!-- About Section -->
<section id="about" class="section">
    <div class="container">
        <h2 class="section-title">About Me</h2>

        <p>
            I'm currently studying Information Technology at Global Reciprocal Colleges. I'm passionate about software development, especially building web applications and learning new technologies. 
            When I'm not coding, I enjoy reading sci-fi novels, playing strategy games, and exploring open-source projects.
        </p>

        <p>
            My main tech stack includes HTML, CSS, JavaScript (React.js), PHP (Laravel), and MySQL. I also have experience with version control using Git and deployment using Netlify and Heroku.
        </p>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="section bg-light">
    <div class="container">
        <h2 class="section-title">My Projects</h2>

        {{-- Example hardcoded projects --}}
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="https://pbs.twimg.com/media/GEzMOAxWwAAFKGn.png?name=orig" class="card-img-top" alt="Task Manager App">
                    <div class="card-body">
                        <h5 class="card-title">Task Manager App</h5>
                        <p class="card-text">A full-stack task management application built with Laravel and Vue.js. Users can create, update, and delete tasks in real-time.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="https://cdn-icons-png.flaticon.com/512/6427/6427303.png" class="card-img-top" alt="Portfolio Website">
                    <div class="card-body">
                        <h5 class="card-title">Personal Portfolio </h5>
                        <p class="card-text">A responsive portfolio site to showcase my work and skills. Built using Laravel Blade, Bootstrap, and custom CSS animations.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="https://static.vecteezy.com/system/resources/previews/026/571/030/non_2x/weather-icon-with-sun-and-cloud-on-transparent-background-free-png.png" class="card-img-top" alt="Weather App">
                    <div class="card-body">
                        <h5 class="card-title">Weather App</h5>
                        <p class="card-text">A JavaScript-based weather app that fetches live data from the OpenWeather API. Users can search cities and view forecasts.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="section">
    <div class="container">
        <h2 class="section-title">Get In Touch</h2>

        <p>If you'd like to collaborate or have any questions, feel free to reach out to me through the contact details below:</p>

        <ul>
            <li><strong>Email:</strong> <a href="mailto:{{ $portfolio['email'] ?? 'john.doe@example.com' }}">{{ $portfolio['email'] ?? 'john.doe@example.com' }}</a></li>
            <li><strong>Phone:</strong> +63 912 345 6789</li>
            <li><strong>Location:</strong> Quezon City, Metro Manila, Philippines</li>
            <li><strong>GitHub:</strong> <a href="https://github.com/username" target="_blank">github.com/username</a></li>
            <li><strong>LinkedIn:</strong> <a href="https://linkedin.com/in/username" target="_blank">linkedin.com/in/username</a></li>
        </ul>
    </div>
</section>

@endsection
