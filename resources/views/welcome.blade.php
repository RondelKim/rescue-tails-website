<!-- filepath: c:\Users\Admin\rescue-tails-website\resources\views\welcome.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rescue Tails</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- Header -->
<header>
    <div class="logo"></div>
    <nav>
        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">Category</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="#">About</a></li>
        </ul>
        <div class="search-bar">
            <input id="search-input" type="text" placeholder="Search something here!">
        </div>
        <button class="donate-btn">Join the community</button>
    </nav>
</header>

    <!-- Banner Section -->
    <section class="banner">
        <div class="banner-content" style="display: flex; align-items: center; justify-content: space-between; gap: 40px;">
            <div style="flex: 1; text-align: left;">
                <h1 style="font-size: 48px; margin-bottom: 16px;">Rescue Tails</h1>
                <p style="color: #00796b; font-weight: bold; font-size: 18px; margin-bottom: 16px;">
                    Every Pup Has a Story. Help Write the Next Chapter.
                </p>
                <p style="font-size: 18px; margin-bottom: 32px;">
                    Having a dog means giving love, healing hearts, and creating a story of hope. At Rescue Tails, you’re not just adopting a pet — you’re becoming part of their journey. Discover 200+ rescue dogs ready for a new beginning—with you.
                </p>
                <div class="banner-buttons" style="display: flex; gap: 16px;">
                    <button style="background-color: #00796b; font-size: 18px;">Join Us</button>
                    <button style="background-color: #00796b; font-size: 18px;">Discover For More</button>
                </div>
            </div>
            <div style="flex: 1;">
                <img class="banner-image" src="/images/banner.png" alt="Banner" style="border-radius: 24px; width: 100%; max-width: 600px;">
            </div>
        </div>
    </section>

    <!-- What's New Section -->
    <section style="max-width: 1200px; margin: 40px auto 0 auto;">
        <div style="margin-bottom: 24px;">
            <span style="color: #00796b; font-weight: bold;">Whats new?</span>
            <h2 style="font-size: 32px; margin-top: 8px;">Take A Look At Some Of Our Pets</h2>
        </div>
        <div class="pets-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 32px;">
            @for ($i = 1; $i <= 9; $i++)
            <div class="pet-card" style="background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); padding: 0 0 16px 0;">
                <img src="/images/dog{{ $i }}.png" alt="Dog {{ $i }}" style="width: 100%; height: 220px; object-fit: cover; border-radius: 16px 16px 0 0;">
                <div style="padding: 16px;">
                    <div style="font-weight: bold; font-size: 16px;">MO{{ $i }}231 - Pomeranian White</div>
                    <div style="font-size: 14px; color: #333; margin: 8px 0;">
                        <span>Gene: Male</span> &nbsp; • &nbsp; <span>Age: 02 months</span>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter" style="margin-top: 48px;">
        <h3 style="font-size: 24px; margin-bottom: 16px;">Register Now So You Don't Miss Our Programs</h3>
        <form style="display: flex; justify-content: center; gap: 0;">
            <input type="email" placeholder="Enter your Email" style="width: 350px; border-radius: 6px 0 0 6px;">
            <button type="submit" style="border-radius: 0 6px 6px 0;">Subscribe Now</button>
        </form>
    </section>

    <!-- Footer -->
    <footer style="background: #fff3e0; margin-top: 48px;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 32px 0;">
            <ul style="display: flex; justify-content: center; gap: 32px; margin-bottom: 16px; list-style: none; padding: 0;">
                <li><a href="#">Home</a></li>
                <li><a href="#">Category</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
            <div style="display: flex; justify-content: center; gap: 24px; margin-bottom: 16px;">
                <a href="#">Terms of Service</a>
                <a href="#">Privacy Policy</a>
            </div>
            <div style="display: flex; justify-content: center; align-items: center; gap: 16px;">
                <img src="/images/rescuetail_logo.png" alt="Rescue Tails Logo" style="height: 48px;">
                <span style="font-size: 14px;">© Rescue Tails 2025 All Rights Reserved</span>
                <div style="margin-left: auto; display: flex; gap: 16px;">
                    <a href="#">Facebook</a>
                    <a href="#">Twitter</a>
                    <a href="#">Instagram</a>
                    <a href="#">YouTube</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>