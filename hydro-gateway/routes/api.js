const express = require('express');
const router = express.Router();
const hydroController = require('../controllers/hydroController');
const hydroLimiter = require('../middleware/rateLimiter');

router.use(hydroLimiter);

router.post('/klasifikasi', hydroController.processClassification);
router.get('/riwayat', hydroController.getHistory);

module.exports = router;