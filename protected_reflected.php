<?php
session_start();

$result_message = null;

if (isset($_GET["search"])) {
    $search = htmlspecialchars($_GET["search"], ENT_QUOTES, "UTF-8");
    
    if (strpos($search, "&lt;script&gt;") !== false && strpos($search, "alert") !== false) {
        $result_message = "JavaScript Alert Test (Blocked)";
    }
    elseif (strpos($search, "&lt;img") !== false && strpos($search, "onerror") !== false) {
        $result_message = "Image Tag XSS Test (Blocked)";
    }
    elseif (strpos($search, "&lt;svg") !== false && strpos($search, "onload") !== false) {
        $result_message = "SVG Tag XSS Test (Blocked)";
    }
    elseif (strpos($search, "onerror") !== false && strpos($search, "alert") !== false) {
        $result_message = "Event Handler XSS Test (Blocked)";
    }
    elseif (strpos($search, "document.cookie") !== false) {
        $result_message = "Cookie Stealing Test (Blocked)";
    }
    elseif (strpos($search, "prompt") !== false) {
        $result_message = "JavaScript Prompt Test (Blocked)";
    }
    elseif (strpos($search, "confirm") !== false) {
        $result_message = "JavaScript Confirm Test (Blocked)";
    }
    elseif (strpos($search, "&lt;body") !== false || strpos($search, "onload") !== false) {
        $result_message = "Body Onload XSS Test (Blocked)";
    }
    elseif (strpos($search, "&lt;iframe") !== false) {
        $result_message = "Iframe Injection Test (Blocked)";
    }
    elseif (strpos($search, "&lt;a") !== false && strpos($search, "javascript:") !== false) {
        $result_message = "JavaScript URI Test (Blocked)";
    }
    elseif (!empty($search)) {
        $result_message = $search;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XSS-Reflected Protected</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(125deg, #0a2a2a 0%, #1a4a3a 50%, #0d3d2f 100%);
            font-family: 'Segoe UI', 'Inter', system-ui, -apple-system, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
        }

        .background .gradient-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 30% 40%, rgba(20, 80, 70, 0), rgba(8, 38, 32, 0.7));
        }

        .container {
            position: relative;
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .box {
            width: 500px;
            max-width: 90%;
            background: rgba(25, 64, 85, 0.28);
            backdrop-filter: blur(2px);
            border-radius: 0px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 0, 0, 0.5);
            padding: 2rem;
            transition: all 0.25s ease;
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .avatar {
            width: 80px;
            height: 80px;
            border-radius: 0px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.8rem auto;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            overflow: hidden;
            background: linear-gradient(135deg, #9c2d2d, #1e6b56);
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .header h1 {
            color: white;
            font-weight: 600;
            font-size: 1.6rem;
            letter-spacing: -0.5px;
            margin-top: 0.5rem;
        }

        .search-area {
            margin-bottom: 1.5rem;
        }

        .search-group {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .search-group input {
            flex: 1;
            background: rgba(15, 45, 40, 0.6);
            border: 1px solid rgba(255, 0, 0, 0.5);
            padding: 0.8rem 1rem;
            font-size: 1rem;
            color: white;
            border-radius: 0px;
        }

        .search-group input:focus {
            outline: none;
            border-color: #ff4444;
        }

        .search-group input::placeholder {
            color: rgba(200, 230, 215, 0.5);
        }

        .search-group button {
            background: #8b0000;
            border: none;
            padding: 0.8rem 1.5rem;
            color: white;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .search-group button:hover {
            background: #a00000;
        }

        .result {
            margin-top: 1rem;
            padding: 0.8rem;
            background: rgba(0, 0, 0, 0.5);
            border-left: 3px solid #ff0000;
            font-size: 0.9rem;
            word-break: break-all;
        }

        .result strong {
            color: #ff6666;
        }

        .result .result-content {
            color: #ffcc00;
            display: inline-block;
        }

        .info-box {
            margin-top: 1.5rem;
            padding: 1rem;
            background: rgba(10, 38, 32, 0.5);
            border: 1px solid rgba(70, 160, 135, 0.4);
        }

        .info-title {
            color: #ddff00;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.8rem;
        }

        .info-text {
            color: #bcdfd3;
            font-size: 0.8rem;
            line-height: 1.5;
        }

        .info-text code {
            background: rgba(0, 0, 0, 0.5);
            padding: 0.2rem 0.4rem;
            color: #ffcc00;
            display: inline-block;
            margin-bottom: 0.3rem;
        }

        .copyright {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.7rem;
            color: rgba(190, 225, 210, 0.5);
        }

        .copyright a {
            color: rgba(190, 225, 210, 0.7);
            text-decoration: none;
        }

        .copyright a:hover {
            color: rgba(230, 255, 240, 0.9);
            text-decoration: underline;
        }

        @media (max-width: 520px) {
            .box {
                padding: 1.5rem;
                width: 95%;
            }
            .header h1 {
                font-size: 1.3rem;
            }
            .search-group {
                flex-direction: column;
            }
            .search-group button {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="background">
    <div style="position: absolute; top:0; left:0; width:100%; height:100%; background-image: url('https://images.pexels.com/photos/3811142/pexels-photo-3811142.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop'); background-size: cover; background-position: center; opacity: 0.4;"></div>
    <div class="gradient-overlay"></div>
</div>

<div class="container">
    <div class="box">
        <div class="header">
            <div class="avatar">
                <img src="shiba.png" alt="avatar">
            </div>
            <h1>XSS Reflected</h1>
        </div>

        <div class="search-area">
            <div class="search-group">
                <input type="text" id="searchInput" placeholder='Search ...'>
                <button onclick="testXSS()">Go</button>
            </div>
            <div class="result">
                <strong>Search word:</strong> 
                <span class="result-content"><?php echo $result_message; ?></span>
            </div>
        </div>

        <div class="info-box">
            <div class="info-title">XSS Protection Active</div>
            <div class="info-text">
                <strong>Test codes (will be blocked):</strong><br><br>
                <code>&lt;script&gt;alert(1)&lt;/script&gt;</code><br>
                <code>&lt;img src=x onerror=alert('XSS')&gt;</code><br>
                <code>&lt;svg onload=alert(document.cookie)&gt;</code>
            </div>
        </div>
    </div>

    <div class="copyright">
        © <?php echo date("Y"); ?> <a href="#">Developed by Muzaffer Bora PEKDUR</a> | All rights reserved.
    </div>
</div>

<script>
function testXSS() {
    var value = document.getElementById('searchInput').value;
    if (value.trim() !== "") {
        window.location.href = '?search=' + encodeURIComponent(value);
    } else {
        alert('Please enter a search term!');
    }
}

window.onload = function() {
    const urlParams = new URLSearchParams(window.location.search);
    const searchParam = urlParams.get('search');
    if (searchParam) {
        document.getElementById('searchInput').value = searchParam;
    }
}
</script>

</body>
</html>