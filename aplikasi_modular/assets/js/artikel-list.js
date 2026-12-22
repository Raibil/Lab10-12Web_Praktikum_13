// assets/js/artikel-list.js - Praktikum 13: pagination dan pencarian dengan Fetch + debounce
const section = document.getElementById('artikel-section');
const keywordInput = document.getElementById('keyword');
const listContainer = document.getElementById('article-list');
const paginationContainer = document.getElementById('pagination');
const statusElement = document.getElementById('status');

// URL endpoint diambil dari atribut data-api-url (diisi PHP), bukan ditulis manual.
const API_URL = section.dataset.apiUrl;

let currentPage = 1;
let debounceTimer = null;
let requestCounter = 0;   // penanda request terbaru agar respons lama tidak menimpa yang baru

async function loadArticles(page = 1) {
  currentPage = page;
  const keyword = keywordInput.value.trim();
  const myRequest = ++requestCounter;

  statusElement.textContent = 'Memuat data...';

  const params = new URLSearchParams({
    q: keyword,
    page: String(currentPage)
  });

  try {
    const response = await fetch(`${API_URL}?${params}`);
    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }

    const result = await response.json();
    if (!result.success) {
      throw new Error(result.message || 'Permintaan gagal');
    }

    // Abaikan respons yang sudah tidak relevan (ada request yang lebih baru).
    if (myRequest !== requestCounter) return;

    currentPage = result.pagination.current_page;
    renderArticles(result.data);
    renderPagination(result.pagination);
    statusElement.textContent =
      `${result.pagination.total} data ditemukan.`;
  } catch (error) {
    if (myRequest !== requestCounter) return;
    listContainer.textContent = 'Data gagal dimuat.';
    paginationContainer.replaceChildren();
    statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
    console.error(error);
  }
}

function renderArticles(items) {
  listContainer.replaceChildren();

  if (items.length === 0) {
    listContainer.textContent = 'Data tidak ditemukan.';
    return;
  }

  items.forEach((item) => {
    const article = document.createElement('article');
    const title = document.createElement('h3');
    const excerpt = document.createElement('p');

    // textContent mencegah data dari server diperlakukan sebagai HTML.
    title.textContent = item.judul;
    excerpt.textContent = item.isi;

    article.append(title, excerpt);
    listContainer.append(article);
  });
}

function renderPagination(info) {
  paginationContainer.replaceChildren();

  if (info.total_pages <= 1) return;

  const prev = document.createElement('button');
  prev.textContent = 'Sebelumnya';
  prev.disabled = info.current_page <= 1;
  prev.addEventListener('click', () => loadArticles(info.current_page - 1));
  paginationContainer.append(prev);

  const label = document.createElement('span');
  label.textContent =
    ` Halaman ${info.current_page} dari ${info.total_pages} `;
  paginationContainer.append(label);

  const next = document.createElement('button');
  next.textContent = 'Berikutnya';
  next.disabled = info.current_page >= info.total_pages;
  next.addEventListener('click', () => loadArticles(info.current_page + 1));
  paginationContainer.append(next);
}

keywordInput.addEventListener('input', () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    loadArticles(1); // Kata kunci baru selalu dimulai dari halaman pertama.
  }, 350);
});

// Muat data awal.
loadArticles(1);
