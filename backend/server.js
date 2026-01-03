import express from "express";
import cors from "cors";
import { config } from "./config.js";
import { createStudentToken, createAdminToken } from "./livekit.js";
import { validateStudent, validateAdmin } from "./auth.js";

const app = express();
app.use(cors());
app.use(express.json());

/* ================= STUDENT TOKEN ================= */
app.post("/api/token/student", async (req, res) => {

  if (!validateStudent(req)) {
    return res.status(401).json({ error: "Invalid student request" });
  }

  const { studentId, examId } = req.body;

  const token = await createStudentToken({ studentId, examId });

  console.log("TOKEN TYPE:", typeof token);
  console.log("TOKEN VALUE:", token);

  res.json({
    token,
    room: `exam_${examId}`,
    role: "student"
  });
});


/* ================= ADMIN TOKEN ================= */
app.post("/api/token/admin", async (req, res) => {

  if (!validateAdmin(req)) {
    return res.status(401).json({ error: "Invalid admin request" });
  }

  const { adminId, examId } = req.body;

  const token = await createAdminToken({ adminId, examId });

  res.json({
    token,
    room: `exam_${examId}`,
    role: "admin"
  });
});


/* ================= HEALTH ================= */
app.get("/health", (_, res) => {
  res.json({ status: "ok" });
});

app.listen(config.port, () => {
  console.log(`🚀 Proctoring backend running on port ${config.port}`);
});
