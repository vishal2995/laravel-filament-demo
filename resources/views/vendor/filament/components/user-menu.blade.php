<div style="color:red;">TEST USER MENU</div>

<select id="theme-switcher" onchange="switchTheme(this.value)" style="margin: 0.5rem 1rem;">
    <option value="">Default (Blue)</option>
    <option value="theme-red">Red</option>
    <option value="theme-green">Green</option>
    <option value="theme-purple">Purple</option>
</select>

<script>
function switchTheme(theme) {
    document.documentElement.classList.remove('theme-red', 'theme-green', 'theme-purple');
    if (theme) {
        document.documentElement.classList.add(theme);
        localStorage.setItem('filament-theme', theme);
    } else {
        localStorage.removeItem('filament-theme');
    }
}
document.addEventListener('DOMContentLoaded', function() {
    const theme = localStorage.getItem('filament-theme');
    if (theme) {
        document.documentElement.classList.add(theme);
        document.getElementById('theme-switcher').value = theme;
    }
});
</script>
