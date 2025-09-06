<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Posts</title>
    <style>
        /* A clean, modern font from Google Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        /* CSS Variables for the new Dark Purple theme */
        :root {
            --bg-color: #161625;
            --card-bg-color: #1e1e3a;
            --text-color: #a9a9de;
            --heading-color: #fffffe;
            --accent-color: #7f5af0;
            --accent-hover-color: #9d86f5;
            --border-color: #2e2e4f;
            --success-bg: #004d40;
            --success-text: #b2dfdb;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 2rem;
            transition: background-color 0.3s ease;
        }

        .main-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* --- SUCCESS ALERT STYLING ADDED HERE --- */
        .alert-success {
            background-color: var(--success-bg);
            color: var(--success-text);
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid var(--accent-color);
        }

        .alert-close-btn {
            background: none;
            border: none;
            color: var(--success-text);
            font-size: 1.5rem;
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.2s ease;
        }

        .alert-close-btn:hover {
            opacity: 1;
        }
        /* --- END OF ALERT STYLING --- */

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--heading-color);
            margin: 0;
        }

        .create-post-btn {
            background-color: var(--accent-color);
            color: var(--heading-color);
            text-decoration: none;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
        }
        
        .create-post-btn span {
            margin-right: 0.5rem;
            font-size: 1.5rem;
            line-height: 1;
        }

        .create-post-btn:hover {
            background-color: var(--accent-hover-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(127, 90, 240, 0.4);
        }

        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .post-card {
            background-color: var(--card-bg-color);
            border-radius: 12px;
            border: 1px solid var(--border-color);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .post-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-color);
        }

        .category-badge {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--accent-color);
            margin-bottom: 0.75rem;
            text-transform: uppercase;
        }

        .post-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--heading-color);
            margin: 0 0 0.5rem 0;
        }

        .post-content {
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex-grow: 1;
        }
        
        .read-more-link {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 600;
            align-self: flex-start;
            transition: color 0.2s ease;
        }
        
        .read-more-link:hover {
            color: var(--accent-hover-color);
            text-decoration: underline;
        }

        .no-posts-message {
            grid-column: 1 / -1;
            text-align: center;
            padding: 3rem;
            background-color: var(--card-bg-color);
            border: 1px solid var(--border-color);
            border-radius: 12px;
        }
    </style>
</head>
<body>

    <div class="main-container">

        @if (session('success'))
            <div class="alert-success">
                <span>{{ session('success') }}</span>
                <button class="alert-close-btn" onclick="this.parentElement.style.display='none'">&times;</button>
            </div>
        @endif

        <header class="page-header">
            <h1>Our Posts</h1>
            <a href="{{ route('posts.create') }}" class="create-post-btn">
                <span>+</span> Create New Post
            </a>
        </header>

        <div class="posts-grid">
            @forelse($posts as $post)
                <div class="post-card">
                    <div class="category-badge">{{ $post->category->name }}</div>
                    <h2 class="post-title">{{ $post->title }}</h2>
                    <p class="post-content">{{ $post->content }}</p>
                    <a href="#" class="read-more-link">Read More →</a>
                </div>
            @empty
                <div class="no-posts-message">
                    <h2>No posts yet.</h2>
                    <p>Why not create the first one?</p>
                </div>
            @endforelse
        </div>

    </div>

</body>
</html>