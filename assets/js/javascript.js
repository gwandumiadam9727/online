// Real-time validation
document.querySelectorAll('input[required]').forEach(inp => {
    inp.addEventListener('blur', () => {
        if (!inp.value) inp.style.border = "2px solid red";
        else inp.style.border = "1px solid #ccc";
    });
});