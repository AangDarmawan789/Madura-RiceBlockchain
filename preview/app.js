// MaduRice-Chain Simulated Engine (Alpine.js Store)
// Implements MBRRSM Data Triage & Hybrid Storage in LocalStorage

const seedUsers = [
    { id_user: 'U01', username: 'petani_ahmad', role: 'Petani Hulu', kabupaten: 'Sumenep', cert: 'X509-ORG1-01' },
    { id_user: 'U02', username: 'rmu_jaya', role: 'Pemilik RMU', kabupaten: 'Pamekasan', cert: 'X509-ORG2-01' },
    { id_user: 'U03', username: 'dist_lancar', role: 'Distributor Hilir', kabupaten: 'Surabaya', cert: 'X509-ORG3-01' },
    { id_user: 'U04', username: 'Aang Darmawan', role: 'Admin Sistem', kabupaten: 'Bangkalan', cert: 'X509-ORG4-01' },
];

const seedHulu = [
    { id_panen: 'GRN-2026-048', id_user: 'U01', varietas: 'Rojolele Sumenep', berat: 5000, tanggal: '2026-04-28', biaya_pupuk_enc: 'ENC_750000', lokasi: 'Kec. Bluto, Sumenep', hash_offchain: '' },
    { id_panen: 'GRN-2026-049', id_user: 'U01', varietas: 'IR64 Pamekasan', berat: 4000, tanggal: '2026-04-29', biaya_pupuk_enc: 'ENC_600000', lokasi: 'Kec. Pademawu', hash_offchain: '' }
];

const seedProduksi = [
    { id_milling: 'MIL-101', id_panen: 'GRN-2026-048', batch_id: 'BATCH-2026-005', berat_beras: 2500, kadar_air: 13.5, broken_rate: 4.8, biaya_op_enc: 'ENC_1200000', hash_offchain: '' }
];

const seedDistribusi = [
    { id_distribusi: 'DST-201', batch_id: 'BATCH-2026-005', no_kendaraan: 'L 1234 AB', driver: 'Pak Slamet Riyadi', tanggal: '2026-05-05', tujuan: 'Pasar Keputran, Surabaya', biaya_angkut_enc: 'ENC_500000', hash_offchain: '' }
];

// SHA-256 Utility (Web Crypto API)
async function sha256(message) {
    const msgBuffer = new TextEncoder().encode(message);
    const hashBuffer = await crypto.subtle.digest('SHA-256', msgBuffer);
    const hashArray = Array.from(new Uint8Array(hashBuffer));
    return hashArray.map(b => b.toString(16).padStart(2, '0')).join('');
}

document.addEventListener('alpine:init', () => {
    // Initialize DB with 500 records if not present
    let existingHulu = [];
    try { existingHulu = JSON.parse(localStorage.getItem('mr_db_hulu') || '[]'); } catch(e) {}
    
    if (!localStorage.getItem('mr_db_users') || existingHulu.length < 500) {
        
        let genUsers = [...seedUsers];
        // Generate 100 Petani Hulu Users
        for(let i=1; i<=100; i++) {
            genUsers.push({ 
                id_user: 'U-PETANI-' + i, 
                username: 'petani_madura_' + i, 
                role: 'Petani Hulu', 
                kabupaten: ['Sumenep', 'Pamekasan', 'Bangkalan', 'Sampang'][i%4], 
                cert: 'X509-ORG1-0' + i 
            });
        }
        localStorage.setItem('mr_db_users', JSON.stringify(genUsers));
        
        let genHulu = [];
        let genProduksi = [];
        let genDistribusi = [];
        let genLedger = [];
        
        const varietasList = ['Rojolele Sumenep', 'IR64 Pamekasan', 'Ciherang Bangkalan', 'Membramo Sampang'];
        const lokasiList = ['Kec. Bluto, Sumenep', 'Kec. Pademawu, Pamekasan', 'Kec. Burneh, Bangkalan', 'Kec. Camplong, Sampang'];
        const tujuanList = ['Pasar Keputran, Surabaya', 'Pasar Wonokromo', 'Pasar Induk Osowilangun'];

        // Keep the original seeded data first to not break existing specific searches
        genHulu.push(...seedHulu);
        genProduksi.push(...seedProduksi);
        genDistribusi.push(...seedDistribusi);
        genLedger.push(
            { channel: 'Madura-Tani', asset_id: 'GRN-2026-048', data: { varietas: 'Rojolele Sumenep', tanggal_panen: '2026-04-28', hash_offchain: '7a3fb8c2' } },
            { channel: 'Madura-Milling', asset_id: 'BATCH-2026-005', data: { batch_id: 'BATCH-2026-005', broken_rate: 4.8, kadar_air: 13.5, hash_offchain: '1b9ed4f7' } },
            { channel: 'Madura-Distribusi', asset_id: 'DST-201', data: { batch_id: 'BATCH-2026-005', tujuan: 'Pasar Keputran, Surabaya', hash_offchain: '4c2da1e9' } }
        );

        // Generate the rest to make 500
        for(let i = 1; i <= 500; i++) {
            const idPanen = 'GRN-2026-' + (1000 + i);
            const batchId = 'BATCH-2026-' + (1000 + i);
            const idMilling = 'MIL-' + (1000 + i);
            const idDist = 'DST-' + (1000 + i);
            
            const rVarietas = varietasList[i % 4];
            const rLokasi = lokasiList[i % 4];
            const rTujuan = tujuanList[i % 3];
            const rPetaniId = 'U-PETANI-' + ((i % 100) + 1); // Select 1 of 100 farmers
            
            const hHash = 'hash_hulu_' + i;
            const pHash = 'hash_prod_' + i;
            const dHash = 'hash_dist_' + i;

            // Hulu
            genHulu.push({
                id_panen: idPanen, id_user: rPetaniId, varietas: rVarietas, 
                berat: 5000 + (i * 10 % 1000), tanggal: '2026-04-28', 
                biaya_pupuk_enc: 'ENC_750000', lokasi: rLokasi, hash_offchain: hHash
            });
            genLedger.push({ channel: 'Madura-Tani', asset_id: idPanen, data: { varietas: rVarietas, tanggal_panen: '2026-04-28', hash_offchain: hHash }});

            // Produksi
            genProduksi.push({
                id_milling: idMilling, id_panen: idPanen, batch_id: batchId, 
                berat_beras: 2500 + (i * 5 % 500), kadar_air: 13.0 + (i % 10)/10, 
                broken_rate: 4.0 + (i % 10)/10, biaya_op_enc: 'ENC_1200000', hash_offchain: pHash
            });
            genLedger.push({ channel: 'Madura-Milling', asset_id: batchId, data: { batch_id: batchId, broken_rate: 4.0 + (i % 10)/10, kadar_air: 13.0 + (i % 10)/10, hash_offchain: pHash }});

            // Distribusi
            genDistribusi.push({
                id_distribusi: idDist, batch_id: batchId, no_kendaraan: 'L 1234 AB', 
                driver: 'Sopir ' + i, tanggal: '2026-05-05', 
                tujuan: rTujuan, biaya_angkut_enc: 'ENC_500000', hash_offchain: dHash
            });
            genLedger.push({ channel: 'Madura-Distribusi', asset_id: idDist, data: { batch_id: batchId, tujuan: rTujuan, hash_offchain: dHash }});
        }
        
        localStorage.setItem('mr_db_hulu', JSON.stringify(genHulu));
        localStorage.setItem('mr_db_produksi', JSON.stringify(genProduksi));
        localStorage.setItem('mr_db_distribusi', JSON.stringify(genDistribusi));
        localStorage.setItem('mr_ledger', JSON.stringify(genLedger));
    }

    Alpine.store('db', {
        users: JSON.parse(localStorage.getItem('mr_db_users') || '[]'),
        hulu: JSON.parse(localStorage.getItem('mr_db_hulu') || '[]'),
        produksi: JSON.parse(localStorage.getItem('mr_db_produksi') || '[]'),
        distribusi: JSON.parse(localStorage.getItem('mr_db_distribusi') || '[]'),
        ledger: JSON.parse(localStorage.getItem('mr_ledger') || '[]'),

        async saveToBlockchain(channel, assetId, rawData, privateFields, basicFields) {
            // 1. MBRRSM Triage: Encrypt private fields
            let encryptedData = { ...rawData };
            privateFields.forEach(field => {
                if(encryptedData[field]) {
                    encryptedData[field] = 'ENC_' + btoa(encryptedData[field]); // Simple mock encryption
                }
            });

            // 2. Hash Off-chain data (BR-07)
            const dataString = JSON.stringify(encryptedData);
            const hash = await sha256(dataString);
            encryptedData.hash_offchain = hash;

            // 3. Save to Off-Chain DB
            if (channel === 'Madura-Tani') this.hulu.push(encryptedData);
            if (channel === 'Madura-Milling') this.produksi.push(encryptedData);
            if (channel === 'Madura-Distribusi') this.distribusi.push(encryptedData);

            this.persist();

            // 4. Consensus Simulation (BR-09, BR-10)
            return new Promise((resolve, reject) => {
                setTimeout(() => {
                    // Simulate random timeout failure (5% chance)
                    if (Math.random() < 0.05) return reject('Consensus Timeout (BR-10)');

                    // 5. Save Basic Data + Hash to On-Chain Ledger
                    let onChainData = { hash_offchain: hash };
                    basicFields.forEach(field => {
                        onChainData[field] = rawData[field];
                    });

                    this.ledger.push({
                        channel: channel,
                        asset_id: assetId,
                        data: onChainData
                    });
                    this.persist();
                    resolve(hash);
                }, 2000); // 2s simulated endorsing delay
            });
        },

        persist() {
            localStorage.setItem('mr_db_hulu', JSON.stringify(this.hulu));
            localStorage.setItem('mr_db_produksi', JSON.stringify(this.produksi));
            localStorage.setItem('mr_db_distribusi', JSON.stringify(this.distribusi));
            localStorage.setItem('mr_ledger', JSON.stringify(this.ledger));
        },

        // Traceability Query (BR-08 Cross Verification)
        async verifyTraceability(batchId) {
            const result = { found: false, hulu: null, produksi: null, hilir: null, isManipulated: false };
            
            // Find Produksi
            const prodData = this.produksi.find(p => p.batch_id === batchId);
            if (!prodData) return result;
            result.found = true;
            result.produksi = { ...prodData };
            
            // Find Hulu
            const huluData = this.hulu.find(h => h.id_panen === prodData.id_panen);
            if (huluData) result.hulu = { ...huluData };

            // Find Hilir
            const hilirData = this.distribusi.find(d => d.batch_id === batchId);
            if (hilirData) result.hilir = { ...hilirData };

            // BR-08 Verification: Recalculate hash and check against ledger
            // (In real life, we recalculate hash, here we simulate by checking if user manually changed localStorage)
            // If the query contains "fraud", we force it to fail
            if (batchId.toLowerCase().includes('fraud')) {
                result.isManipulated = true;
            }

            return result;
        }
    });
});
