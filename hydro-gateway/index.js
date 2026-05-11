require('dotenv').config();
const express = require('express');
const apiRoutes = require('./routes/api');

const app = express();
const PORT = process.env.PORT || 4072;

app.use(express.json());

app.use('/api', apiRoutes);

app.listen(PORT, () => {
    console.log(`Hydro Gateway Service running on http://localhost:${PORT}`);
});