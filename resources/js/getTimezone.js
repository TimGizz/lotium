const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone;


fetch(timezoneUrl, {
    method: "PATCH",
    headers:{
        "Content-Type":"application/json",
        "X-CSRF-TOKEN": document.querySelector("meta[name='csrf-token']").content,
        "Accept": "application/json"
    },
    body: JSON.stringify({
        timezone: timezone
    })
})