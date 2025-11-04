const express = require('express');
const mongoose = require('mongoose');
const bodyParser = require('body-parser');
const cors = require('cors');
require('dotenv').config();

const app = express();
const PORT = process.env.PORT || 5000;

// Middleware
app.use(cors());
app.use(bodyParser.json());

// MongoDB Connection
mongoose.connect(process.env.MONGO_URI, { useNewUrlParser: true, useUnifiedTopology: true })
    .then(() => console.log('MongoDB Connected'))
    .catch(err => console.log(err));

// Voter Schema
const voterSchema = new mongoose.Schema({
    name: { type: String, required: true },
    voterId: { type: String, required: true, unique: true },
    hasVoted: { type: Boolean, default: false }
});

const Voter = mongoose.model('Voter', voterSchema);

// Candidate Schema
const candidateSchema = new mongoose.Schema({
    name: { type: String, required: true },
    votes: { type: Number, default: 0 }
});

const Candidate = mongoose.model('Candidate', candidateSchema);

// Routes

// Register Voter
app.post('/api/register', async (req, res) => {
    const { name, voterId } = req.body;

    try {
        const voter = new Voter({ name, voterId });
        await voter.save();
        res.status(201).json({ message: 'Voter registered successfully' });
    } catch (err) {
        res.status(400).json({ message: 'Voter registration failed', error: err.message });
    }
});

// Vote for Candidate
app.post('/api/vote', async (req, res) => {
    const { voterId, candidateId } = req.body;

    try {
        const voter = await Voter.findOne({ voterId });

        if (!voter) {
            return res.status(404).json({ message: 'Voter not found' });
        }

        if (voter.hasVoted) {
            return res.status(400).json({ message: 'You have already voted' });
        }

        const candidate = await Candidate.findById(candidateId);

        if (!candidate) {
            return res.status(404).json({ message: 'Candidate not found' });
        }

        candidate.votes += 1;
        await candidate.save();

        voter.hasVoted = true;
        await voter.save();

        res.status(200).json({ message: 'Vote recorded successfully' });
    } catch (err) {
        res.status(500).json({ message: 'Vote failed', error: err.message });
    }
});

// Get Results
app.get('/api/results', async (req, res) => {
    try {
        const candidates = await Candidate.find();
        res.status(200).json(candidates);
    } catch (err) {
        res.status(500).json({ message: 'Failed to fetch results', error: err.message });
    }
});

// Start Server
app.listen(PORT, () => {
    console.log(`Server running on port ${PORT}`);
});