export function validateStudent(req) {
  return req.headers["x-internal-key"] === process.env.INTERNAL_API_KEY;
}

export function validateAdmin(req) {
  return req.headers["x-internal-key"] === process.env.INTERNAL_API_KEY;
}
