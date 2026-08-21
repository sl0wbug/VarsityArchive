# C-CodeRacer 🏎️💡

> A full-stack, syntax-aware C code speed typing platform built to bridge the gap between touch typing and programming muscle memory.

---

## 📌 Overview

**C-CodeRacer** is an interactive web application designed specifically for C programming language developers and students. Unlike generic typing platforms that focus on standard English prose, C-CodeRacer evaluates typing performance against actual C code constructs—including pointers, loops, special symbols, and proper indentation.

---

## 🚀 Key Features

* **Syntax-Aware Evaluation:** Practice C programs categorized by difficulty (Easy, Medium, Hard) ranging from basic conditionals to sorting algorithms and matrix operations.
* **Real-Time Keystroke Metrics:** Live tracking of **Words Per Minute (WPM)**, **Accuracy percentage**, and **Elapsed Time**[cite: 1].
* **Mistake-Sensitive Accuracy Engine:** Records every physical keypress—penalizing errors even if corrected with backspaces to encourage precision[cite: 1].
* **Zero-Config Portability:** Built with SQLite for lightweight, seamless cross-platform deployment across local networks[cite: 1].

---

## 🛠️ Tech Stack

* **Backend:** Laravel (PHP 8.x) following a strict MVC architecture[cite: 1]
* **Database:** SQLite 3[cite: 1]
* **Frontend:** Vanilla JavaScript (ES6) & Tailwind CSS[cite: 1]

---

## ⚡ Quick Start & Installation

### Prerequisites
* PHP >= 8.1
* Composer
* SQLite3 extension enabled in PHP

### Local Setup

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/YOUR_USERNAME/c-coderacer.git](https://github.com/YOUR_USERNAME/c-coderacer.git)
   cd c-coderacer
