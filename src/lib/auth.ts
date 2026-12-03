import { betterAuth } from "better-auth";
import { mongodbAdapter } from "better-auth/adapters/mongodb";
import { jwt } from "better-auth/plugins";
import { MongoClient } from "mongodb";

const uri = process.env.MONGODB_URI!;
const dbName = process.env.MONGODB_DB_NAME || "travel-agency";

declare global {
  var _authMongoClient: MongoClient | undefined;
}

const authClient = global._authMongoClient ?? (global._authMongoClient = new MongoClient(uri));
const db = authClient.db(dbName);

export const auth = betterAuth({
  database: mongodbAdapter(db, { client: authClient }),
  secret: process.env.BETTER_AUTH_SECRET,
  baseURL: process.env.BETTER_AUTH_URL || "http://localhost:3000",
  emailAndPassword: {
    enabled: true,
    requireEmailVerification: false,
  },
  user: {
    additionalFields: {
      role: {
        type: "string",
        required: false,
        defaultValue: "Editor",
      },
      username: {
        type: "string",
        required: false,
      },
      permissions: {
        type: "string",
        required: false,
        defaultValue: "limited",
      },
    },
  },
  plugins: [jwt()],
});

export type AuthSession = typeof auth.$Infer.Session;
