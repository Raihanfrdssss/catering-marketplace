<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Kami Catering</title>
    <style>
        :root{font-family:system-ui,sans-serif;color:#19251f;background:#f7f8f7} body{margin:0} main{max-width:460px;margin:3rem auto;padding:0 1rem} .card{background:#fff;border:1px solid #dfe5e0;border-radius:10px;padding:1.5rem} a{color:#236b49} label{display:block;font-weight:600;margin-top:1rem} input:not([type=radio]){box-sizing:border-box;width:100%;min-height:44px;border:1px solid #a6b2a9;border-radius:6px;padding:.6rem;font:inherit} button{min-height:44px;margin-top:1.5rem;padding:.6rem 1rem;background:#236b49;color:white;border:0;border-radius:6px;font:inherit;cursor:pointer} :focus-visible{outline:3px solid #2e8058;outline-offset:2px} .error{color:#b42318} fieldset{margin-top:1rem;border:1px solid #dfe5e0;border-radius:6px} fieldset label{display:inline-block;margin:.5rem 1rem .5rem 0}
    </style>
</head>
<body><main><p><a href="/">Kami Catering</a></p><div class="card">@yield('content')</div></main></body>
</html>
