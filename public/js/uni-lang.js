// Person 5: BM / EN switch for the university pages.
(() => {
    const bm = {
        'University Directory': 'Direktori Universiti',
        "Explore Malaysia's public universities and their website performance.": 'Terokai universiti awam Malaysia dan prestasi laman web mereka.',
        'All universities': 'Semua universiti',
        'Published results': 'Keputusan diterbitkan',
        'Evaluated': 'Telah dinilai',
        'No result yet': 'Belum ada keputusan',
        'Not audited yet': 'Belum diaudit',
        'All': 'Semua',
        '🎰 Spin & Pick': '🎰 Pusing & Pilih',
        '⭐ My Favourites (': '⭐ Kegemaran Saya (',
        'List View': 'Paparan Senarai',
        'Card View': 'Paparan Kad',
        'Showing': 'Memaparkan',
        'universities': 'universiti',
        'Details': 'Butiran',
        'Website': 'Laman Web',
        'No universities found.': 'Tiada universiti dijumpai.',
        "Today's pick": 'Pilihan hari ini',
        'View Details': 'Lihat Butiran',
        'Close': 'Tutup',
        '🌐 Visit Website': '🌐 Lawati Laman Web',
        '📖 About the University': '📖 Tentang Universiti',
        '✅ Website Audit Criteria': '✅ Kriteria Audit Laman Web',
        'Audits recorded:': 'Audit direkodkan:',
        '🗺️ Location Map': '🗺️ Peta Lokasi',
        'The map needs an internet connection.': 'Peta memerlukan sambungan internet.',
        'Back to list': 'Kembali ke senarai',
        '★ Favourited': '★ Sudah Digemari',
        '☆ Add to Favourites': '☆ Tambah ke Kegemaran',
        '👆 Click a criterion to learn more.': '👆 Klik kriteria untuk tahu lebih lanjut.',
        'Is the website attractive and easy to use?': 'Adakah laman web menarik dan mudah digunakan?',
        'Does it display well on a phone?': 'Adakah paparannya elok di telefon?',
        'Is the connection safe, for example using HTTPS?': 'Adakah sambungannya selamat, contohnya guna HTTPS?',
        'Do the pages load quickly?': 'Adakah halaman dimuatkan dengan cepat?',
        'Is the information complete and up to date?': 'Adakah maklumatnya lengkap dan terkini?',
        "Malaysia's oldest university, offering a wide range of programmes and known for its research.": 'Universiti tertua di Malaysia, menawarkan pelbagai program dan terkenal dengan penyelidikan.',
        'A university that champions Malay as a language of knowledge.': 'Universiti yang memartabatkan bahasa Melayu sebagai bahasa ilmu.',
        'A university in Penang, strong in science and sustainability.': 'Universiti di Pulau Pinang yang kuat dalam sains dan kelestarian.',
        'Rooted in agricultural education, now offering diverse fields of study.': 'Bermula daripada pendidikan pertanian, kini menawarkan pelbagai bidang pengajian.',
        'A university known for engineering and technology.': 'Universiti yang terkenal dalam kejuruteraan dan teknologi.',
        'A university with many campuses nationwide, providing education opportunities for Bumiputera.': 'Universiti dengan banyak kampus di seluruh negara, memberi peluang pendidikan kepada Bumiputera.',
        'A university that integrates knowledge with Islamic values, with students from many countries.': 'Universiti yang menggabungkan ilmu dengan nilai Islam, dengan pelajar dari pelbagai negara.',
        'A public university in Sabah, contributing to state development and Borneo environmental studies.': 'Universiti awam di Sabah yang menyumbang kepada pembangunan negeri dan kajian alam sekitar Borneo.',
        'A public university in Sarawak, contributing to research and the local community.': 'Universiti awam di Sarawak yang menyumbang kepada penyelidikan dan komuniti setempat.',
        'Known for management, business and social sciences.': 'Terkenal dalam pengurusan, perniagaan dan sains sosial.',
        'Focuses on education and trains future teachers.': 'Berfokus kepada pendidikan dan melahirkan bakal guru.',
        'Focuses on engineering, technology and technical education.': 'Berfokus kepada kejuruteraan, teknologi dan pendidikan teknikal.',
        'A technical university that emphasises practical learning and industry links.': 'Universiti teknikal yang menekankan pembelajaran praktikal dan hubungan industri.',
        'Focuses on engineering and technology.': 'Berfokus kepada kejuruteraan dan teknologi.',
        'A university in Perlis focusing on engineering and technology.': 'Universiti di Perlis yang berfokus kepada kejuruteraan dan teknologi.',
        'Known for marine, maritime and aquatic resource sciences.': 'Terkenal dalam sains marin, maritim dan sumber akuatik.',
        'A university in Terengganu offering fields such as Islamic studies, health and science.': 'Universiti di Terengganu yang menawarkan bidang seperti pengajian Islam, kesihatan dan sains.',
        'A university in Kelantan that emphasises entrepreneurship.': 'Universiti di Kelantan yang menekankan keusahawanan.',
        'Integrates revealed knowledge (naqli) and rational knowledge (aqli) in its studies.': 'Menggabungkan ilmu naqli dan aqli dalam pengajian.',
        'Focuses on defence studies and produces military officers.': 'Berfokus kepada pengajian pertahanan dan melahirkan pegawai tentera.'
    };
    const cariTeks = { en: 'Type a name, acronym or location...', ms: 'Taip nama, singkatan atau lokasi...' };

    const main = document.querySelector('main');
    let lang = 'en';
    try { lang = localStorage.getItem('lang') || 'en'; } catch (e) {}

    const butang = document.createElement('button');
    butang.type = 'button';
    butang.className = 'btn btn-sm btn-outline-primary d-block ms-auto mb-2';
    main.prepend(butang);

    function terjemah() {
        const walker = document.createTreeWalker(main, NodeFilter.SHOW_TEXT);
        let node;
        while ((node = walker.nextNode())) {
            if (butang.contains(node) || node.parentElement.closest('script, style')) continue;
            // If the page changed the text, remember the new English version.
            if (node.nodeValue !== node.hasil) node.asal = node.nodeValue;
            const kunci = node.asal.trim();
            node.hasil = lang === 'ms' && bm[kunci] ? node.asal.replace(kunci, () => bm[kunci]) : node.asal;
            if (node.nodeValue !== node.hasil) node.nodeValue = node.hasil;
        }
        const cari = document.getElementById('cari');
        if (cari) cari.placeholder = cariTeks[lang];
    }

    function papar() {
        butang.textContent = lang === 'en' ? '🌏 Bahasa Melayu' : '🌏 English';
        terjemah();
    }

    butang.addEventListener('click', () => {
        lang = lang === 'en' ? 'ms' : 'en';
        try { localStorage.setItem('lang', lang); } catch (e) {}
        papar();
    });

    new MutationObserver(terjemah).observe(main, { childList: true, subtree: true, characterData: true });
    papar();
})();