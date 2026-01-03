import { AccessToken } from "livekit-server-sdk";
import { config } from "./config.js";

export function createStudentToken({ studentId, examId }) {
  const roomName = `exam_${examId}`;
  const identity = `student_${studentId}`;

  const token = new AccessToken(
    config.apiKey,
    config.apiSecret,
    {
      identity,
      name: `Student ${studentId}`,
      metadata: JSON.stringify({
        role: "student",
        studentId,
        examId
      })
    }
  );

  token.addGrant({
    room: roomName,
    roomJoin: true,
    canPublish: true,
    canSubscribe: false
  });

  return token.toJwt();
}

export function createAdminToken({ adminId, examId }) {
  const roomName = `exam_${examId}`;
  const identity = `admin_${adminId}`;

  const token = new AccessToken(
    config.apiKey,
    config.apiSecret,
    {
      identity,
      name: `Admin ${adminId}`,
      metadata: JSON.stringify({
        role: "admin",
        adminId
      })
    }
  );

  token.addGrant({
    room: roomName,
    roomJoin: true,
    canPublish: false,
    canSubscribe: true
  });

  return token.toJwt();
}
