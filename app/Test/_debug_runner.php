<?php
$cookie = sys_get_temp_dir() . '/dbg_cookies.txt';
@unlink($cookie);
function req($url, $fields = [], $cookie = false) {
    global $cookie;
    $ch = curl_init($url);
    $opts = [CURLOPT_RETURNTRANSFER=>1,CURLOPT_POST=>1,CURLOPT_POSTFIELDS=>$fields,CURLOPT_HTTPHEADER=>['PROFCAGENT: 1']];
    if ($cookie) { $opts[CURLOPT_COOKIEJAR]=$cookie; $opts[CURLOPT_COOKIEFILE]=$cookie; }
    curl_setopt_array($ch, $opts);
    $body = curl_exec($ch);
    echo "URL $url code=".curl_getinfo($ch,CURLINFO_HTTP_CODE)."\n$body\n\n";
    curl_close($ch);
}
req('http://localhost/profc/fc5/users/login', ['data[User][username]'=>'player@test.local','data[User][password]'=>'Test1234!','data[User][language]'=>'fa'], true);
req('http://localhost/profc/fc5/matches/livematchfinished', ['matchId'=>'999999999'], true);
req('http://localhost/profc/fc5/matches/matchrunnermanual');
