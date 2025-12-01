/* ---------------------------------------------------
   ADVANCED COOKIE TRACKING SYSTEM
--------------------------------------------------- */

if (!document.cookie.includes("visitor_id")) {
    document.cookie =
        "visitor_id=" + Math.random().toString(36).substring(2) +
        "; path=/; max-age=" + (60 * 60 * 24 * 365);
}

if (!sessionStorage.getItem("session_id")) {
    sessionStorage.setItem("session_id", "sess_" + Math.random().toString(36).substring(2));
}

let visitor_id = document.cookie.split("visitor_id=")[1]?.split(";")[0];
let session_id = sessionStorage.getItem("session_id");

// CLICK HEATMAP
document.addEventListener("click", function (e) {
    let clickData = {
        heatmap_event: true,
        visitor_id,
        session_id,
        page_url: window.location.href,
        click_x: e.clientX,
        click_y: e.clientY,
        scroll_depth: window.scrollY,
        screen_width: window.innerWidth,
        screen_height: window.innerHeight
    };

    fetch("/track/store_cookies.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify(clickData)
    });
});

// SCROLL HEATMAP
let lastSentDepth = 0;

window.addEventListener("scroll", function () {
    let depth = Math.round(
        (window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100
    );

    if (depth - lastSentDepth < 10) return;
    lastSentDepth = depth;

    let scrollData = {
        heatmap_event: true,
        visitor_id,
        session_id,
        page_url: window.location.href,
        click_x: 0,
        click_y: 0,
        scroll_depth: depth,
        screen_width: window.innerWidth,
        screen_height: window.innerHeight
    };

    fetch("/track/store_cookies.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify(scrollData)
    });
});
