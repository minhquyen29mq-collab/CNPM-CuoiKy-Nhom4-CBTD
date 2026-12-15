// Chỉ lọc danh sách và ẩn kết quả cũ khi nhập. PHP chạy toàn bộ ca và xác định PASS/FAIL.
const search = document.querySelector('#search');
const onlyFail = document.querySelector('#showFail');
const cases = Array.from(document.querySelectorAll('a.case'));
function filterCases() {
    const term = search.value.trim().toLocaleLowerCase('vi');
    let shown = 0;
    for (const row of cases) {
        const matches = row.textContent.toLocaleLowerCase('vi').includes(term);
        row.hidden = !matches || (onlyFail.getAttribute('aria-pressed') === 'true' && row.dataset.state !== 'fail');
        if (!row.hidden) shown++;
    }
    document.querySelector('#empty').hidden = shown !== 0;
}
search.addEventListener('input', filterCases);
onlyFail.addEventListener('click', () => {
    onlyFail.setAttribute('aria-pressed', onlyFail.getAttribute('aria-pressed') === 'true' ? 'false' : 'true');
    filterCases();
});
const nav = document.querySelector('nav');
const current = document.querySelector('[aria-current]');
if (current.offsetTop + current.offsetHeight > nav.clientHeight) {
    nav.scrollTop = current.offsetTop - nav.clientHeight / 2;
}
document.querySelector('form').addEventListener('input', () => {
    document.querySelector('#result').hidden = true;
    document.querySelector('#pending').hidden = false;
    document.querySelector('#mode').textContent = 'Chưa chạy lại';
    document.querySelector('.stats').hidden = true;
    current.querySelector('i').textContent = '–';
    current.querySelector('i').removeAttribute('title');
});
