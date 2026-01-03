import dotenv from "dotenv";
dotenv.config();

export const config = {
  apiKey: process.env.LIVEKIT_API_KEY,
  apiSecret: process.env.LIVEKIT_API_SECRET,
  livekitUrl: process.env.LIVEKIT_URL,
  port: process.env.PORT || 3000,
};
