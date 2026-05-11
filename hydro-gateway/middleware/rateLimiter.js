const rateLimit = require('express-rate-limit');

const hydroLimiter = rateLimit({
    windowMs: 60 * 1000, 
    max: 5,              
    message: { 
        status: 429,
        error: "Terlalu banyak permintaan, coba lagi nanti." 
    },
    standardHeaders: true,
    legacyHeaders: false,
});

module.exports = hydroLimiter;