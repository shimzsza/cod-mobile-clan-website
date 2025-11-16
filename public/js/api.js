// This file handles API calls to the backend for CRUD operations, such as fetching members, events, and leaderboard data.

const apiBaseUrl = 'http://localhost/api'; // Adjust the base URL as needed

// Function to fetch clan members
async function fetchMembers() {
    try {
        const response = await fetch(`${apiBaseUrl}/members.php`);
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        const members = await response.json();
        return members;
    } catch (error) {
        console.error('Error fetching members:', error);
    }
}

// Function to fetch tournaments
async function fetchTournaments() {
    try {
        const response = await fetch(`${apiBaseUrl}/tournaments.php`);
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        const tournaments = await response.json();
        return tournaments;
    } catch (error) {
        console.error('Error fetching tournaments:', error);
    }
}

// Function to fetch leaderboard data
async function fetchLeaderboard() {
    try {
        const response = await fetch(`${apiBaseUrl}/leaderboard.php`);
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        const leaderboard = await response.json();
        return leaderboard;
    } catch (error) {
        console.error('Error fetching leaderboard:', error);
    }
}

// Function to add a new member
async function addMember(memberData) {
    try {
        const response = await fetch(`${apiBaseUrl}/members.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(memberData),
        });
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('Error adding member:', error);
    }
}

// Function to update a member
async function updateMember(memberId, memberData) {
    try {
        const response = await fetch(`${apiBaseUrl}/members.php?id=${memberId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(memberData),
        });
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('Error updating member:', error);
    }
}

// Function to delete a member
async function deleteMember(memberId) {
    try {
        const response = await fetch(`${apiBaseUrl}/members.php?id=${memberId}`, {
            method: 'DELETE',
        });
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('Error deleting member:', error);
    }
}