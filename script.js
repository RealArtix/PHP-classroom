    // AJAX lekérdező függvény (Fetch API)
    function fetchRoster(classFilter) {
        const container = document.getElementById('roster-container');
        container.style.opacity = '0.5';

        fetch(`?ajax=1&class=${encodeURIComponent(classFilter)}`)
            .then(response => {
                if (!response.ok) throw new Error('Hálózati hiba történt');
                return response.text();
            })
            .then(html => {
                container.innerHTML = html;
                container.style.opacity = '1';
            })
            .catch(error => {
                container.innerHTML = '<p style="color:red;">Hiba a névsor betöltésekor.</p>';
                console.error(error);
            });
    }

    // Menüpont 1: Teljes iskolanévsor
    function showAllStudents() {
        document.getElementById('btn-all').classList.add('active');
        document.getElementById('btn-class').classList.remove('active');
        document.getElementById('list-title').innerText = 'Teljes iskolanévsor';
        fetchRoster('all');
    }

    // Menüpont 2: Kiválasztott osztály
    function showSelectedClass() {
        document.getElementById('btn-class').classList.add('active');
        document.getElementById('btn-all').classList.remove('active');
        const selectedClass = document.getElementById('class-select').value;
        document.getElementById('list-title').innerText = `${selectedClass} osztály névsora`;
        fetchRoster(selectedClass);
    }

    // Ha a lenyíló listában váltunk osztályt, automatikusan átváltunk az osztály nézetre és frissítünk
    function onClassChange() {
        showSelectedClass();
    }

    // Oldal betöltésekor alapértelmezetten betöltjük a teljes névsort
    document.addEventListener('DOMContentLoaded', () => {
        showAllStudents();
    });
