const axios = require('axios');
const SERVICE_B_URL = process.env.SERVICE_B_URL || "http://103.147.92.134:4172";

exports.processClassification = async (req, res) => {
    try {
        const { ph, lembap_udara } = req.body;

        if (ph === undefined || lembap_udara === undefined) {
            return res.status(400).json({ error: "Data pH dan Kelembapan wajib diisi!" });
        }
        
        if (typeof ph !== 'number' || typeof lembap_udara !== 'number') {
            return res.status(400).json({ error: "Format data harus berupa angka!" });
        }

        if (ph < 0 || ph > 14) {
            return res.status(400).json({ error: "Nilai pH tidak valid (0-14)" });
        }

        const response = await axios.post(`${SERVICE_B_URL}/api/prediksi.php`, {
            ph,
            lembap_udara
        });

        res.status(200).json({
            status: "success",
            input: { ph, lembap_udara },
            prediksi: response.data.prediksi,
            model_confidence: response.data.nilai_confidence
        });

    } catch (error) {
        res.status(500).json({ 
            error: "Gagal terhubung ke ML Service ",
            message: error.message 
        });
    }
};

exports.getHistory = async (req, res) => {
    try {
        const response = await axios.get(`${SERVICE_B_URL}/api/history.php`);
        res.status(200).json(response.data);
    } catch (error) {
        res.status(500).json({ error: "Gagal mengambil data riwayat dari Database" });
    }
};