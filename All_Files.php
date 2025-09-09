text<?php
session_start();
$conn = new mysqli("localhost", "uaosgoziu56jm", "i0yvztqo0dbe", "dbtprwaggorfsr");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audible Clone - Homepage</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
            color: #333;
        }
        header {
            background: linear-gradient(90deg, #ff8c00, #ffa500);
            padding: 20px;
            text-align: center;
            color: white;
        }
        nav {
            display: flex;
            justify-content: center;
            background: #333;
            padding: 10px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }
        nav a:hover {
            color: #ff8c00;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }
        .featured, .categories {
            margin-bottom: 40px;
        }
        .featured h2, .categories h2 {
            text-align: center;
            color: #ff8c00;
        }
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .book-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
            padding: 10px;
            transition: transform 0.3s;
        }
        .book-card:hover {
            transform: scale(1.05);
        }
        .book-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .book-card h3 {
            font-size: 1.2em;
            margin: 10px 0;
        }
        .book-card p {
            color: #666;
            font-size: 0.9em;
        }
        .book-card button {
            background: #ff8c00;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 5px;
        }
        .book-card button:hover {
            background: #e07b00;
        }
        @media (max-width: 600px) {
            .book-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Audible Clone</h1>
        <p>Discover Your Next Favorite Audiobook</p>
    </header>
    <nav>
        <a href="#" onclick="redirectTo('index.php')">Home</a>
        <a href="#" onclick="redirectTo('library.php')">Library</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="#" onclick="redirectTo('dashboard.php')">Dashboard</a>
            <a href="#" onclick="redirectTo('logout.php')">Logout</a>
        <?php else: ?>
            <a href="#" onclick="redirectTo('login.php')">Login/Signup</a>
        <?php endif; ?>
    </nav>
    <div class="container">
        <section class="featured">
            <h2>Featured Audiobooks</h2>
            <div class="book-grid">
                <div class="book-card">
                    <img src="https://via.placeholder.com/150" alt="Book 1">
                    <h3>Book Title 1</h3>
                    <p>Fiction | 8h 30m</p>
                    <button onclick="redirectTo('player.php?book_id=1')">Listen Now</button>
                </div>
                <div class="book-card">
                    <img src="https://via.placeholder.com/150" alt="Book 2">
                    <h3>Book Title 2</h3>
                    <p>Non-Fiction | 6h 15m</p>
                    <button onclick="redirectTo('player.php?book_id=2')">Listen Now</button>
                </div>
                <div class="book-card">
                    <img src="https://via.placeholder.com/150" alt="Book 3">
                    <h3>Book Title 3</h3>
                    <p>Self-Development | 7h 45m</p>
                    <button onclick="redirectTo('player.php?book_id=3')">Listen Now</button>
                </div>
                <div class="book-card">
                    <img src="https://via.placeholder.com/150" alt="Book 4">
                    <h3>Book Title 4</h3>
                    <p>Fiction | 9h 20m</p>
                    <button onclick="redirectTo('player.php?book_id=4')">Listen Now</button>
                </div>
            </div>
        </section>
        <section class="categories">
            <h2>Browse by Category</h2>
            <div class="book-grid">
                <div class="book-card">
                    <h3>Fiction</h3>
                    <p>Explore thrilling stories</p>
                    <button onclick="redirectTo('library.php?category=fiction')">Browse</button>
                </div>
                <div class="book-card">
                    <h3>Non-Fiction</h3>
                    <p>Learn something new</p>
                    <button onclick="redirectTo('library.php?category=non-fiction')">Browse</button>
                </div>
                <div class="book-card">
                    <h3>Self-Development</h3>
                    <p>Grow and improve</p>
                    <button onclick="redirectTo('library.php?category=self-development')">Browse</button>
                </div>
            </div>
        </section>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>

<?php $conn->close(); ?>text<?php
session_start();
$conn = new mysqli("localhost", "uaosgoziu56jm", "i0yvztqo0dbe", "dbtprwaggorfsr");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $action = $_POST['action'];

    if ($action == "signup") {
        $name = $_POST['name'];
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $hashed_password);
        if ($stmt->execute()) {
            echo "<script>alert('Signup successful! Please login.'); window.location.href='login.php';</script>";
        } else {
            echo "<script>alert('Error during signup.');</script>";
        }
        $stmt->close();
    } elseif ($action == "login") {
        $sql = "SELECT id, password FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                echo "<script>window.location.href='dashboard.php';</script>";
            } else {
                echo "<script>alert('Invalid password.');</script>";
            }
        } else {
            echo "<script>alert('No user found with that email.');</script>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Signup - Audible Clone</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: linear-gradient(to bottom, #f4f4f4, #e0e0e0);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .auth-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .auth-container h2 {
            color: #ff8c00;
            margin-bottom: 20px;
        }
        .auth-container input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .auth-container button {
            background: #ff8c00;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
        }
        .auth-container button:hover {
            background: #e07b00;
        }
        .toggle {
            margin-top: 20px;
            color: #333;
        }
        .toggle a {
            color: #ff8c00;
            text-decoration: none;
        }
        .toggle a:hover {
            text-decoration: underline;
        }
        @media (max-width: 600px) {
            .auth-container {
                padding: 20px;
                margin: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <h2 id="form-title">Login</h2>
        <form id="auth-form" method="POST">
            <input type="hidden" name="action" id="action" value="login">
            <input type="text" name="name" id="name" placeholder="Full Name" style="display: none;">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <div class="toggle">
            <p>Don't have an account? <a href="#" onclick="toggleForm()">Sign Up</a></p>
        </div>
    </div>
    <script>
        function toggleForm() {
            const formTitle = document.getElementById('form-title');
            const actionInput = document.getElementById('action');
            const nameInput = document.getElementById('name');
            const toggleText = document.querySelector('.toggle p');
            if (formTitle.textContent === 'Login') {
                formTitle.textContent = 'Sign Up';
                actionInput.value = 'signup';
                nameInput.style.display = 'block';
                toggleText.innerHTML = 'Already have an account? <a href="#" onclick="toggleForm()">Login</a>';
            } else {
                formTitle.textContent = 'Login';
                actionInput.value = 'login';
                nameInput.style.display = 'none';
                toggleText.innerHTML = 'Don\'t have an account? <a href="#" onclick="toggleForm()">Sign Up</a>';
            }
        }
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>

<?php $conn->close(); ?>text<?php
session_start();
$conn = new mysqli("localhost", "uaosgoziu56jm", "i0yvztqo0dbe", "dbtprwaggorfsr");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$category = isset($_GET['category']) ? $_GET['category'] : '';
$books = [
    ['id' => 1, 'title' => 'Book Title 1', 'category' => 'fiction', 'description' => 'An exciting fiction story.', 'duration' => '8h 30m', 'cover' => 'https://via.placeholder.com/150'],
    ['id' => 2, 'title' => 'Book Title 2', 'category' => 'non-fiction', 'description' => 'Learn about the world.', 'duration' => '6h 15m', 'cover' => 'https://via.placeholder.com/150'],
    ['id' => 3, 'title' => 'Book Title 3', 'category' => 'self-development', 'description' => 'Grow your skills.', 'duration' => '7h 45m', 'cover' => 'https://via.placeholder.com/150'],
    ['id' => 4, 'title' => 'Book Title 4', 'category' => 'fiction', 'description' => 'A thrilling tale.', 'duration' => '9h 20m', 'cover' => 'https://via.placeholder.com/150']
];
$filtered_books = $category ? array_filter($books, function($book) use ($category) {
    return $book['category'] === $category;
}) : $books;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audiobook Library - Audible Clone</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
            color: #333;
        }
        header {
            background: linear-gradient(90deg, #ff8c00, #ffa500);
            padding: 20px;
            text-align: center;
            color: white;
        }
        nav {
            display: flex;
            justify-content: center;
            background: #333;
            padding: 10px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }
        nav a:hover {
            color: #ff8c00;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .book-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
            padding: 10px;
            transition: transform 0.3s;
        }
        .book-card:hover {
            transform: scale(1.05);
        }
        .book-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .book-card h3 {
            font-size: 1.2em;
            margin: 10px 0;
        }
        .book-card p {
            color: #666;
            font-size: 0.9em;
        }
        .book-card button {
            background: #ff8c00;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 5px;
        }
        .book-card button:hover {
            background: #e07b00;
        }
        @media (max-width: 600px) {
            .book-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Audiobook Library</h1>
    </header>
    <nav>
        <a href="#" onclick="redirectTo('index.php')">Home</a>
        <a href="#" onclick="redirectTo('library.php')">Library</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="#" onclick="redirectTo('dashboard.php')">Dashboard</a>
            <a href="#" onclick="redirectTo('logout.php')">Logout</a>
        <?php else: ?>
            <a href="#" onclick="redirectTo('login.php')">Login/Signup</a>
        <?php endif; ?>
    </nav>
    <div class="container">
        <h2><?php echo $category ? ucfirst($category) : 'All Audiobooks'; ?></h2>
        <div class="book-grid">
            <?php foreach ($filtered_books as $book): ?>
                <div class="book-card">
                    <img src="<?php echo $book['cover']; ?>" alt="<?php echo $book['title']; ?>">
                    <h3><?php echo $book['title']; ?></h3>
                    <p><?php echo $book['description']; ?> | <?php echo $book['duration']; ?></p>
                    <button onclick="redirectTo('player.php?book_id=<?php echo $book['id']; ?>')">Listen Now</button>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button onclick="saveBook(<?php echo $book['id']; ?>)">Save to Library</button>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
        function saveBook(bookId) {
            fetch('save_book.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'book_id=' + bookId
            }).then(response => response.json()).then(data => {
                alert(data.message);
            });
        }
    </script>
</body>
</html>

<?php $conn->close(); ?>text<?php
session_start();
$conn = new mysqli("localhost", "uaosgoziu56jm", "i0yvztqo0dbe", "dbtprwaggorfsr");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$book_id = isset($_GET['book_id']) ? (int)$_GET['book_id'] : 0;
$books = [
    1 => ['title' => 'Book Title 1', 'audio' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3'],
    2 => ['title' => 'Book Title 2', 'audio' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3'],
    3 => ['title' => 'Book Title 3', 'audio' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3'],
    4 => ['title' => 'Book Title 4', 'audio' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3']
];
$book = isset($books[$book_id]) ? $books[$book_id] : null;

if ($book && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT progress FROM user_progress WHERE user_id = ? AND book_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $progress = $result->num_rows > 0 ? $result->fetch_assoc()['progress'] : 0;
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audiobook Player - Audible Clone</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: linear-gradient(to bottom, #f4f4f4, #e0e0e0);
            color: #333;
        }
        header {
            background: linear-gradient(90deg, #ff8c00, #ffa500);
            padding: 20px;
            text-align: center;
            color: white;
        }
        nav {
            display: flex;
            justify-content: center;
            background: #333;
            padding: 10px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }
        nav a:hover {
            color: #ff8c00;
        }
        .player-container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            text-align: center;
        }
        .player-container h2 {
            color: #ff8c00;
        }
        audio {
            width: 100%;
            margin: 20px 0;
        }
        .controls {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .controls button {
            background: #ff8c00;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .controls button:hover {
            background: #e07b00;
        }
        .speed-control select {
            padding: 5px;
            border-radius: 5px;
        }
        @media (max-width: 600px) {
            .player-container {
                margin: 10px;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Audiobook Player</h1>
    </header>
    <nav>
        <a href="#" onclick="redirectTo('index.php')">Home</a>
        <a href="#" onclick="redirectTo('library.php')">Library</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="#" onclick="redirectTo('dashboard.php')">Dashboard</a>
            <a href="#" onclick="redirectTo('logout.php')">Logout</a>
        <?php else: ?>
            <a href="#" onclick="redirectTo('login.php')">Login/Signup</a>
        <?php endif; ?>
    </nav>
    <div class="player-container">
        <?php if ($book): ?>
            <h2><?php echo $book['title']; ?></h2>
            <audio id="audio-player" src="<?php echo $book['audio']; ?>"></audio>
            <div class="controls">
                <button onclick="rewind()">Rewind 10s</button>
                <button onclick="playPause()">Play/Pause</button>
                <button onclick="forward()">Forward 10s</button>
            </div>
            <div class="speed-control">
                <select id="speed" onchange="changeSpeed()">
                    <option value="1">1x</option>
                    <option value="1.5">1.5x</option>
                    <option value="2">2x</option>
                </select>
            </div>
        <?php else: ?>
            <p>Book not found.</p>
        <?php endif; ?>
    </div>
    <script>
        const audio = document.getElementById('audio-player');
        let isPlaying = false;
        <?php if ($book && isset($progress)): ?>
            audio.currentTime = <?php echo $progress; ?>;
        <?php endif; ?>

        function playPause() {
            if (isPlaying) {
                audio.pause();
            } else {
                audio.play();
            }
            isPlaying = !isPlaying;
        }

        function rewind() {
            audio.currentTime = Math.max(0, audio.currentTime - 10);
        }

        function forward() {
            audio.currentTime = Math.min(audio.duration, audio.currentTime + 10);
        }

        function changeSpeed() {
            const speed = document.getElementById('speed').value;
            audio.playbackRate = parseFloat(speed);
        }

        audio.ontimeupdate = function() {
            <?php if (isset($_SESSION['user_id'])): ?>
                fetch('save_progress.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'book_id=<?php echo $book_id; ?>&progress=' + audio.currentTime
                });
            <?php endif; ?>
        };

        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>

<?php $conn->close(); ?>text<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$conn = new mysqli("localhost", "uaosgoziu56jm", "i0yvztqo0dbe", "dbtprwaggorfsr");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT b.id, b.title, p.progress FROM user_books ub JOIN books b ON ub.book_id = b.id LEFT JOIN user_progress p ON b.id = p.book_id AND p.user_id = ? WHERE ub.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$saved_books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Audible Clone</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
            color: #333;
        }
        header {
            background: linear-gradient(90deg, #ff8c00, #ffa500);
            padding: 20px;
            text-align: center;
            color: white;
        }
        nav {
            display: flex;
            justify-content: center;
            background: #333;
            padding: 10px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }
        nav a:hover {
            color: #ff8c00;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .book-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
            padding: 10px;
            transition: transform 0.3s;
        }
        .book-card:hover {
            transform: scale(1.05);
        }
        .book-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .book-card h3 {
            font-size: 1.2em;
            margin: 10px 0;
        }
        .book-card p {
            color: #666;
            font-size: 0.9em;
        }
        .book-card button {
            background: #ff8c00;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 5px;
        }
        .book-card button:hover {
            background: #e07b00;
        }
        @media (max-width: 600px) {
            .book-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>User Dashboard</h1>
    </header>
    <nav>
        <a href="#" onclick="redirectTo('index.php')">Home</a>
        <a href="#" onclick="redirectTo('library.php')">Library</a>
        <a href="#" onclick="redirectTo('dashboard.php')">Dashboard</a>
        <a href="#" onclick="redirectTo('logout.php')">Logout</a>
    </nav>
    <div class="container">
        <h2>Your Saved Audiobooks</h2>
        <div class="book-grid">
            <?php foreach ($saved_books as $book): ?>
                <div class="book-card">
                    <img src="https://via.placeholder.com/150" alt="<?php echo $book['title']; ?>">
                    <h3><?php echo $book['title']; ?></h3>
                    <p>Progress: <?php echo round($book['progress'] / 60, 1); ?> minutes</p>
                    <button onclick="redirectTo('player.php?book_id=<?php echo $book['id']; ?>')">Continue Listening</button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>

<?php $conn->close(); ?>text<?php
session_start();
$conn = new mysqli("localhost", "uaosgoziu56jm", "i0yvztqo0dbe", "dbtprwaggorfsr");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_SESSION['user_id']) && isset($_POST['book_id'])) {
    $user_id = $_SESSION['user_id'];
    $book_id = (int)$_POST['book_id'];
    $sql = "INSERT INTO user_books (user_id, book_id) VALUES (?, ?) ON DUPLICATE KEY UPDATE user_id=user_id";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $book_id);
    if ($stmt->execute()) {
        echo json_encode(['message' => 'Book saved to your library!']);
    } else {
        echo json_encode(['message' => 'Error saving book.']);
    }
    $stmt->close();
} else {
    echo json_encode(['message' => 'Please log in to save books.']);
}
$conn->close();
?>text<?php
session_start();
$conn = new mysqli("localhost", "uaosgoziu56jm", "i0yvztqo0dbe", "dbtprwaggorfsr");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_SESSION['user_id']) && isset($_POST['book_id']) && isset($_POST['progress'])) {
    $user_id = $_SESSION['user_id'];
    $book_id = (int)$_POST['book_id'];
    $progress = (float)$_POST['progress'];
    $sql = "INSERT INTO user_progress (user_id, book_id, progress) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE progress = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iidd", $user_id, $book_id, $progress, $progress);
    $stmt->execute();
    $stmt->close();
}
$conn->close();
?>text<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Audible Clone</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: linear-gradient(to bottom, #f4f4f4, #e0e0e0);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
            color: #333;
        }
        .logout-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .logout-container h2 {
            color: #ff8c00;
        }
        .logout-container button {
            background: #ff8c00;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        .logout-container button:hover {
            background: #e07b00;
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <h2>Logged Out</h2>
        <p>You have been successfully logged out.</p>
        <button onclick="redirectTo('index.php')">Return to Home</button>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>textCREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT,
    duration VARCHAR(50),
    cover_url VARCHAR(255)
);

CREATE TABLE user_books (
    user_id INT,
    book_id INT,
    PRIMARY KEY (user_id, book_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);

CREATE TABLE user_progress (
    user_id INT,
    book_id INT,
    progress FLOAT DEFAULT 0,
    PRIMARY KEY (user_id, book_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);

INSERT INTO books (title, category, description, duration, cover_url) VALUES
('Book Title 1', 'fiction', 'An exciting fiction story.', '8h 30m', 'https://via.placeholder.com/150'),
('Book Title 2', 'non-fiction', 'Learn about the world.', '6h 15m', 'https://via.placeholder.com/150'),
('Book Title 3', 'self-development', 'Grow your skills.', '7h 45m', 'https://via.placeholder.com/150'),
('Book Title 4', 'fiction', 'A thrilling tale.', '9h 20m', 'https://via.placeholder.com/150');
