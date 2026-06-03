<?php

function page(string $filename, array $data = null)
{
    if (!is_null($data)) {
        extract($data);
    }
    require_once __DIR__ . "/../" . $filename . ".php";
}

function controller(string $st): void
{
    $arr = explode("@", $st);
    $controllerFile = $arr[0];
    $controllerFun = $arr[1];
    require_once __DIR__ . "/../../controllers/" . $controllerFile . ".php";
    call_user_func($controllerFun);
}

function router(array $routes): void
{
    $path = $_SERVER["PATH_INFO"] ?? "/";
    $st = $routes[$path] ?? false;
    if ($st) {
        controller($st);
    } else {
        page("not-found");
    }
}

function dd(mixed $data): never
{
    echo '
    <style>
        .dd-container{
            background:#0f172a;
            color:#e2e8f0;
            padding:24px;
            margin:20px;
            border-radius:12px;
            border:1px solid #334155;
            box-shadow:0 10px 25px rgba(0,0,0,.3);
            font-family:JetBrains Mono, Fira Code, Consolas, monospace;
            overflow:auto;
        }

        .dd-header{
            color:#38bdf8;
            font-size:14px;
            font-weight:700;
            margin-bottom:12px;
            text-transform:uppercase;
            letter-spacing:.05em;
        }

        .dd-container pre{
            margin:0;
            white-space:pre-wrap;
            word-break:break-word;
            line-height:1.6;
            font-size:14px;
        }
    </style>

    <div class="dd-container">
        <div class="dd-header">Dump & Die</div>
        <pre>';

    print_r($data);

    echo '</pre></div>';

    die();
}

function includes(string $filename): void
{
    require_once __DIR__ . "/" . $filename . ".php";
}



function assets(string $filepath = ''): string
{
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        ? 'https'
        : 'http';

    return $protocol . '://' . $_SERVER['HTTP_HOST'] . '/' . ltrim($filepath, '/');
}

function url(string $filepath = '', array $data = null): string
{
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        ? 'https'
        : 'http';


    return $protocol . '://' . $_SERVER['HTTP_HOST'] . '/' . ltrim($filepath, '/') . (is_null($data) ? "" : "?" . http_build_query($data));
}


//db func

function connect()
{
    global $config;
    return mysqli_connect($config["db_host"], $config["db_user"], $config["db_password"], $config["db_name"]);
}


function query(string $sql): bool
{
    mysqli_query(connect(), $sql);

    return true;
}

function fetchOne(string $sql): array
{
    $result =  mysqli_query(connect(), $sql);
    $row = mysqli_fetch_assoc($result);

    return $row;
}

function fetchAll(string $sql): array
{
    $result =  mysqli_query(connect(), $sql);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}


function redirect(string $url): void
{
    header("Location:" . $url);
}
