<?php
$user = $_SESSION['user'] ?? null;
?>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="./">
            <img src="./public/logo.png" style="max-width: 300px;">
        </a>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link active" href="./">Home</a>
                </li>

                <?php if ($user && isset($user['username'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="./server/requests.php?logout=true">Logout(<?php echo ucfirst($_SESSION['user']['username']) ?>)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?ask=true">Ask a Query</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?u-id=<?php echo $_SESSION['user']['user_id'] ?>">My Queries</a>
                    </li>
                <?php } else { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="?login=true">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?signup=true">SignUp</a>
                    </li>
                <?php } ?>

                <li class="nav-item">
                    <a class="nav-link" href="?latest=true">Recent Query</a>
                </li>

            </ul>
        </div>
        <form class="d-flex" action="">
            <input class="form-control me-2" name="search" type="search" placeholder="Search queries">
            <button class="btn btn-outline-success" type="submit">Search</button>
        </form>
    </div>
</nav>